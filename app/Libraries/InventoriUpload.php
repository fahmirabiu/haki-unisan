<?php

namespace App\Libraries;

use CodeIgniter\HTTP\Files\UploadedFile;

class InventoriUpload
{
    public const MAX_CERT_KB       = 5120;
    public const MAX_DOC_KB        = 5120;
    public const MAX_SUPPORTING_KB = 2048;
    public const MAX_SUPPORTING_COUNT = 10;

    /** @var list<string> */
    public const ALLOWED_EXT = ['pdf', 'jpg', 'jpeg', 'png', 'webp'];

    /** @var list<string> */
    public const ALLOWED_MIME = [
        'application/pdf',
        'image/jpeg',
        'image/png',
        'image/webp',
    ];

    protected string $basePath;

    public function __construct()
    {
        $this->basePath = WRITEPATH . 'uploads' . DIRECTORY_SEPARATOR . 'inventori' . DIRECTORY_SEPARATOR;
    }

    public function buildFolder(int $year, string $facultySlug, string $typeSlug): string
    {
        $folder = $year . '/' . $facultySlug . '/' . $typeSlug . '/';
        $full   = $this->basePath . $folder;

        if (! is_dir($full)) {
            mkdir($full, 0755, true);
        }

        return $folder;
    }

    public function slugify(string $text): string
    {
        $text = strtolower(trim($text));
        $text = preg_replace('/[^a-z0-9]+/', '-', $text) ?? 'umum';

        return trim($text, '-') ?: 'umum';
    }

    /**
     * Validasi file upload; mengembalikan pesan error atau null jika valid.
     */
    public function validateUploadedFile(?UploadedFile $file, string $label, int $maxKb, bool $required = false): ?string
    {
        if ($file === null || $file->getError() === UPLOAD_ERR_NO_FILE) {
            return $required ? "{$label} wajib diunggah." : null;
        }

        if (! $file->isValid()) {
            return match ($file->getError()) {
                UPLOAD_ERR_INI_SIZE, UPLOAD_ERR_FORM_SIZE => "{$label} melebihi batas ukuran (max {$maxKb} KB).",
                UPLOAD_ERR_PARTIAL               => "{$label} hanya terunggah sebagian.",
                default                          => "{$label} gagal diunggah.",
            };
        }

        if ($file->getSize() > $maxKb * 1024) {
            return "{$label} maksimal {$maxKb} KB.";
        }

        $ext = strtolower($file->getExtension());
        if (! in_array($ext, self::ALLOWED_EXT, true)) {
            return "{$label} harus berformat PDF, JPG, PNG, atau WebP.";
        }

        $mime = $file->getMimeType();
        if (! in_array($mime, self::ALLOWED_MIME, true)) {
            return "{$label} memiliki tipe file tidak diizinkan ({$mime}).";
        }

        if ($ext === 'pdf' && $mime !== 'application/pdf') {
            return "{$label} harus berupa file PDF yang valid.";
        }

        if (in_array($ext, ['jpg', 'jpeg', 'png', 'webp'], true) && ! str_starts_with($mime, 'image/')) {
            return "{$label} harus berupa file gambar yang valid.";
        }

        return null;
    }

    public function store(?UploadedFile $file, string $relativeFolder, string $prefix = 'doc'): ?string
    {
        if ($file === null || ! $file->isValid() || $file->hasMoved()) {
            return null;
        }

        $full = $this->basePath . $relativeFolder;
        if (! is_dir($full)) {
            mkdir($full, 0755, true);
        }

        $newName = $prefix . '_' . time() . '_' . $file->getRandomName();
        $file->move($full, $newName);

        return 'uploads/inventori/' . $relativeFolder . $newName;
    }

    public function absolutePath(?string $relative): ?string
    {
        if ($relative === null || $relative === '') {
            return null;
        }

        $path = str_starts_with($relative, 'uploads/inventori/')
            ? WRITEPATH . $relative
            : $this->basePath . ltrim($relative, '/');

        return is_file($path) ? $path : null;
    }

    public function deleteRelative(?string $relative): void
    {
        $path = $this->absolutePath($relative);
        if ($path !== null && is_file($path)) {
            unlink($path);
        }
    }

    /**
     * Hapus semua file fisik terkait satu record inventori.
     */
    public function deleteAllFilesForRecord(array $item): void
    {
        $paths = array_filter([
            $item['certificate_file'] ?? null,
            $item['application_letter_file'] ?? null,
            $item['registration_proof_file'] ?? null,
        ]);

        $decoded = $item['supporting_files'] ?? null;
        if (is_string($decoded) && $decoded !== '') {
            $list = json_decode($decoded, true);
            if (is_array($list)) {
                foreach ($list as $p) {
                    $paths[] = $p;
                }
            }
        }

        foreach ($paths as $rel) {
            $this->deleteRelative($rel);
        }

        $docPath = $item['document_path'] ?? null;
        if ($docPath !== null && $docPath !== '') {
            $dir = $this->basePath . trim($docPath, '/');
            if (is_dir($dir)) {
                $this->removeDirectory($dir);
            }
        }
    }

    protected function removeDirectory(string $dir): void
    {
        if (! is_dir($dir)) {
            return;
        }
        $items = scandir($dir);
        if ($items === false) {
            return;
        }
        foreach ($items as $item) {
            if ($item === '.' || $item === '..') {
                continue;
            }
            $path = $dir . DIRECTORY_SEPARATOR . $item;
            is_dir($path) ? $this->removeDirectory($path) : @unlink($path);
        }
        @rmdir($dir);
    }
}
