<?php

namespace App\Http\Controllers;

use App\Domain\Activity\ActivityLogger;
use App\Domain\Files\FileStore;
use App\Models\Complaint;
use App\Models\Ncr;
use App\Models\NcrAction;
use App\Models\NcrEffectivenessCheck;
use App\Models\Risk;
use App\Models\StoredFile;
use App\Support\FileResponse;
use Illuminate\Http\Request;

/** Unduhan & pratinjau lampiran modul Tahap 2 (keluhan, NCR & bukti tindakan/efektivitas, risiko) dengan cek hak akses. */
class AttachmentController extends Controller
{
    public function __invoke(Request $request, string $uuid, FileStore $files, ActivityLogger $log)
    {
        return $this->serve($request, $uuid, $files, $log, false);
    }

    /** Pratinjau lampiran di browser (PDF/gambar), hak akses sama dengan unduhan. */
    public function preview(Request $request, string $uuid, FileStore $files, ActivityLogger $log)
    {
        return $this->serve($request, $uuid, $files, $log, true);
    }

    private function serve(Request $request, string $uuid, FileStore $files, ActivityLogger $log, bool $inline)
    {
        $file = StoredFile::where('uuid', $uuid)->firstOrFail();
        $owner = $file->attachable;
        $root = match (true) {
            $owner instanceof Complaint, $owner instanceof Ncr, $owner instanceof Risk => $owner,
            $owner instanceof NcrAction, $owner instanceof NcrEffectivenessCheck => $owner->ncr,
            default => null,
        };
        $user = $request->user();
        if ($owner instanceof \App\Models\QualityRecord) {
            abort_unless(\App\Models\QualityRecord::whereKey($owner->id)->visibleTo($user)->exists(), 403);
            $root = $owner;
        } elseif ($owner instanceof \App\Models\Facility || $owner instanceof \App\Models\FacilityLog) {
            abort_unless($user->can('sarana.lihat'), 403);
            $root = $owner instanceof \App\Models\Facility ? $owner : $owner->facility;
        } elseif ($perm = match (true) {
            $owner instanceof \App\Models\AuditProgram, $owner instanceof \App\Models\Audit => 'audit.lihat',
            $owner instanceof \App\Models\ManagementReview => 'tinjauan.lihat',
            $owner instanceof \App\Models\Innovation => 'inovasi.lihat',
            $owner instanceof \App\Models\PerformanceReport => 'laporan.lihat',
            $owner instanceof \App\Models\EvidencePackage => 'paket.unduh',
            default => null,
        }) {
            abort_unless($user->can($perm) || ($owner instanceof \App\Models\Audit && $owner->auditor_id === $user->id), 403);
            $root = $owner;
        } elseif ($owner instanceof \App\Models\Supplier) {
            abort_unless($user->can('pemasok.lihat'), 403);
            $root = $owner;
        } else {
            abort_if(! $root, 404);
            $this->authorize('view', $root);
        }

        abort_if($inline && ! $file->isPreviewable(), 404, 'Pratinjau tidak tersedia untuk jenis berkas ini.');
        $tmp = $files->toTemp($file);
        $inline
            ? $log->log('lihat', "Melihat pratinjau {$file->original_name}", $root, ['file' => $file->uuid])
            : $log->log('unduh', "Mengunduh {$file->original_name}", $root, ['file' => $file->uuid]);

        return FileResponse::send($tmp, $file->original_name, $file->mime, $inline);
    }
}
