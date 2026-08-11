<?php

namespace App\Libraries;

use CodeIgniter\HTTP\Files\UploadedFile;

class SubmissionUpload
{
    protected string $pdfPath = 'uploads/submissions/pdf';
    protected string $imagePath = 'uploads/submissions/images';

    public function uploadPdf(?UploadedFile $file): ?string
    {
        if ($file === null || ! $file->isValid() || $file->hasMoved()) {
            return null;
        }

        if (! $file->hasMoved()) {
            $newName = $file->getRandomName();
            $file->move(FCPATH . $this->pdfPath, $newName);

            return $this->pdfPath . '/' . $newName;
        }

        return null;
    }

    public function uploadImage(?UploadedFile $file): ?string
    {
        if ($file === null || ! $file->isValid() || $file->hasMoved()) {
            return null;
        }

        if (! $file->hasMoved()) {
            $newName = $file->getRandomName();
            $file->move(FCPATH . $this->imagePath, $newName);

            return $this->imagePath . '/' . $newName;
        }

        return null;
    }

    public function deleteFile(?string $path): void
    {
        if ($path === null || $path === '') {
            return;
        }

        $fullPath = FCPATH . $path;

        if (is_file($fullPath)) {
            unlink($fullPath);
        }
    }
}
