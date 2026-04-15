<?php

declare(strict_types=1);

namespace App\Helpers;

use App\Models\Media;

final class Upload
{
    /** @return array{ok:bool, path?:string, error?:string} */
    public static function image(array $file, string $subfolder = 'images'): array
    {
        $cfg = require dirname(__DIR__, 2) . '/config/app.php';
        if (($file['error'] ?? UPLOAD_ERR_NO_FILE) === UPLOAD_ERR_NO_FILE) {
            return ['ok' => false, 'error' => 'Sin archivo'];
        }
        if (($file['error'] ?? 0) !== UPLOAD_ERR_OK) {
            return ['ok' => false, 'error' => 'Error de carga'];
        }
        $max = ($cfg['upload_max_mb'] ?? 8) * 1024 * 1024;
        if (($file['size'] ?? 0) > $max) {
            return ['ok' => false, 'error' => 'Archivo demasiado grande'];
        }
        $finfo = new \finfo(FILEINFO_MIME_TYPE);
        $mime = $finfo->file($file['tmp_name']) ?: '';
        if (!in_array($mime, $cfg['allowed_image_mimes'], true)) {
            return ['ok' => false, 'error' => 'Tipo de imagen no permitido'];
        }
        $ext = match ($mime) {
            'image/jpeg' => 'jpg',
            'image/png' => 'png',
            'image/webp' => 'webp',
            'image/gif' => 'gif',
            default => 'bin',
        };
        $name = bin2hex(random_bytes(16)) . '.' . $ext;
        $rel = trim($subfolder, '/') . '/' . $name;
        $destDir = dirname(__DIR__, 2) . '/public/uploads/' . trim($subfolder, '/');
        if (!is_dir($destDir) && !mkdir($destDir, 0755, true) && !is_dir($destDir)) {
            return ['ok' => false, 'error' => 'No se pudo crear carpeta'];
        }
        $dest = $destDir . '/' . $name;
        if (!move_uploaded_file($file['tmp_name'], $dest)) {
            return ['ok' => false, 'error' => 'No se pudo guardar'];
        }
        Media::create([
            'filename' => $file['name'] ?? $name,
            'path' => $rel,
            'mime' => $mime,
            'size_bytes' => (int) ($file['size'] ?? 0),
            'alt_text' => null,
        ]);
        return ['ok' => true, 'path' => $rel];
    }

    /** @return array{ok:bool, path?:string, error?:string} */
    public static function documentPdf(array $file, string $subfolder = 'docs'): array
    {
        $cfg = require dirname(__DIR__, 2) . '/config/app.php';
        if (($file['error'] ?? UPLOAD_ERR_NO_FILE) === UPLOAD_ERR_NO_FILE) {
            return ['ok' => false, 'error' => 'Sin archivo'];
        }
        if (($file['error'] ?? 0) !== UPLOAD_ERR_OK) {
            return ['ok' => false, 'error' => 'Error de carga'];
        }
        $finfo = new \finfo(FILEINFO_MIME_TYPE);
        $mime = $finfo->file($file['tmp_name']) ?: '';
        if (!in_array($mime, $cfg['allowed_doc_mimes'], true)) {
            return ['ok' => false, 'error' => 'Solo PDF'];
        }
        $name = bin2hex(random_bytes(12)) . '.pdf';
        $rel = trim($subfolder, '/') . '/' . $name;
        $destDir = dirname(__DIR__, 2) . '/public/uploads/' . trim($subfolder, '/');
        if (!is_dir($destDir) && !mkdir($destDir, 0755, true) && !is_dir($destDir)) {
            return ['ok' => false, 'error' => 'No se pudo crear carpeta'];
        }
        $dest = $destDir . '/' . $name;
        if (!move_uploaded_file($file['tmp_name'], $dest)) {
            return ['ok' => false, 'error' => 'No se pudo guardar'];
        }
        Media::create([
            'filename' => $file['name'] ?? $name,
            'path' => $rel,
            'mime' => $mime,
            'size_bytes' => (int) ($file['size'] ?? 0),
            'alt_text' => null,
        ]);
        return ['ok' => true, 'path' => $rel];
    }
}
