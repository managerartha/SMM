<?php

namespace App\Support;

use Symfony\Component\HttpFoundation\BinaryFileResponse;
use Symfony\Component\HttpFoundation\HeaderUtils;

/**
 * Respons berkas privat: unduhan (attachment) atau pratinjau di browser (inline).
 * Berkas sementara dihapus setelah dikirim.
 */
final class FileResponse
{
    /** Jenis berkas yang aman ditampilkan langsung di browser. */
    public const PREVIEWABLE = ['pdf', 'jpg', 'jpeg', 'png'];

    public static function previewable(?string $extension): bool
    {
        return in_array(strtolower((string) $extension), self::PREVIEWABLE, true);
    }

    public static function send(string $tmp, string $name, string $mime, bool $inline = false): BinaryFileResponse
    {
        $headers = ['Content-Type' => $mime, 'X-Content-Type-Options' => 'nosniff', 'Cache-Control' => 'private, no-store'];

        if ($inline) {
            $ext = pathinfo($name, PATHINFO_EXTENSION);
            $headers['Content-Disposition'] = HeaderUtils::makeDisposition(HeaderUtils::DISPOSITION_INLINE, $name, 'berkas'.($ext !== '' ? '.'.$ext : ''));

            return response()->file($tmp, $headers)->deleteFileAfterSend();
        }

        return response()->download($tmp, $name, $headers)->deleteFileAfterSend();
    }
}
