<?php

namespace App\Services;

use App\Models\InventoryModel;
use App\Models\SubmissionModel;

class InventoriService
{
    public function __construct(
        protected InventoryModel $inventoryModel = new InventoryModel(),
        protected SubmissionModel $submissionModel = new SubmissionModel(),
    ) {
    }

    public function existsForSubmission(int $submissionId): bool
    {
        return $this->inventoryModel->where('submission_id', $submissionId)->first() !== null;
    }

    /**
     * Buat draft inventori dari pengajuan (tanpa sertifikat).
     *
     * @return int|false ID inventori
     */
    public function createFromSubmission(int $submissionId, array $extra = [])
    {
        if ($this->existsForSubmission($submissionId)) {
            return false;
        }

        $submission = $this->submissionModel->getWithRelations($submissionId);
        if ($submission === null) {
            return false;
        }

        $certNumber = $extra['certificate_number'] ?? ('CERT-' . date('Y') . '-' . strtoupper(substr(uniqid(), -6)));

        $data = [
            'submission_id'     => $submissionId,
            'certificate_number'=> $certNumber,
            'title'             => $submission['judul'],
            'type'              => submission_to_inventori_type($submission['jenis_haki']),
            'owner_name'        => $extra['owner_name'] ?? ($submission['pemohon_nama'] ?? 'Tidak diketahui'),
            'faculty_id'        => $extra['faculty_id'] ?? null,
            'study_program_id'  => $submission['study_program_id'] ?? null,
            'issue_date'        => $extra['issue_date'] ?? date('Y-m-d'),
            'expired_date'      => $extra['expired_date'] ?? null,
            'status'            => 'aktif',
            'document_link'     => $extra['document_link'] ?? null,
        ];

        return $this->inventoryModel->insert($data);
    }
}
