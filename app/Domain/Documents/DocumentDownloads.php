<?php

namespace App\Domain\Documents;

use App\Domain\Activity\ActivityLogger;
use App\Domain\Files\FileStore;
use App\Domain\Files\PdfTools;
use App\Models\DocumentRevision;
use App\Models\User;
use App\Support\Format;
use App\Support\Settings;
use Illuminate\Support\Facades\Gate;
use Symfony\Component\HttpFoundation\BinaryFileResponse;
use Symfony\Component\HttpFoundation\HeaderUtils;

/**
 * Unduhan & pratinjau dokumen terkendali — selalu lewat sini (cek hak akses + tanda air + log).
 */
class DocumentDownloads
{
    public function __construct(private FileStore $files, private PdfTools $pdf, private ActivityLogger $log) {}

    /**
     * Pratinjau PDF di browser (inline, tidak diunduh). Hak akses & tanda air sama dengan unduhan PDF.
     */
    public function preview(User $user, DocumentRevision $rev): BinaryFileResponse
    {
        return $this->revision($user, $rev, 'pdf', true);
    }

    public function revision(User $user, DocumentRevision $rev, string $kind = 'pdf', bool $inline = false): BinaryFileResponse
    {
        $ability = $kind === 'source' ? 'downloadSource' : 'downloadRevision';
        Gate::forUser($user)->authorize($ability, $rev);

        $file = $kind === 'source' ? $rev->sourceFile : $rev->pdfFile;
        abort_if(! $file, 404, 'Berkas tidak tersedia.');
        abort_if($inline && ! $file->isPdf(), 404, 'Pratinjau hanya tersedia untuk berkas PDF.');
        $verb = $inline ? 'dilihat' : 'diunduh';

        $tmp = $this->files->toTemp($file);
        $stamp = Format::dateTime(now());
        $label = $rev->fullLabel();

        if ($file->isPdf()) {
            [$big, $line] = match ($rev->status) {
                DocumentRevision::EFFECTIVE => [null, "SALINAN TERKENDALI - {$label} - {$verb} oleh {$user->name} - {$stamp}. Salinan cetak tidak terkendali; periksa versi berlaku di SMM."],
                DocumentRevision::EXPIRED => ['TIDAK TERKENDALI', "TIDAK TERKENDALI - {$label} telah kedaluwarsa - {$verb} oleh {$user->name} - {$stamp}"],
                default => ['DRAF - BELUM BERLAKU', "DRAF {$rev->statusLabel()} - {$label} - {$verb} oleh {$user->name} - {$stamp}"],
            };
            $skip = $rev->status === DocumentRevision::EFFECTIVE && ! Settings::get('watermark.controlled_copy', true);
            if (! $skip) {
                $out = $tmp.'.wm.pdf';
                $this->pdf->watermark($tmp, $out, $big, $line);
                @unlink($tmp);
                $tmp = $out;
            }
        }

        $name = $this->files->cleanName($label.' - '.$rev->document->title).($kind === 'source' ? ' (sumber)' : '').'.'.$file->extension;
        $headers = ['Content-Type' => $file->mime, 'X-Content-Type-Options' => 'nosniff', 'Cache-Control' => 'private, no-store'];

        if ($inline) {
            $this->log->log('lihat', "Melihat pratinjau {$label} ({$rev->statusLabel()})", $rev->document, ['revision_id' => $rev->id, 'file' => $file->uuid], $user);

            return response()->file($tmp, $headers + ['Content-Disposition' => HeaderUtils::makeDisposition(HeaderUtils::DISPOSITION_INLINE, $name, 'dokumen.pdf')])
                ->deleteFileAfterSend();
        }

        $this->log->log('unduh', "Mengunduh {$label} ({$rev->statusLabel()}, ".($kind === 'source' ? 'file sumber' : 'PDF').')', $rev->document, ['revision_id' => $rev->id, 'file' => $file->uuid], $user);

        return response()->download($tmp, $name, $headers)->deleteFileAfterSend();
    }
}
