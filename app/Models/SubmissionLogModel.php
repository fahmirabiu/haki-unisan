<?php

namespace App\Models;

use CodeIgniter\Model;

class SubmissionLogModel extends Model
{
    protected $table            = 'submission_logs';
    protected $primaryKey       = 'id';
    protected $useAutoIncrement = true;
    protected $returnType       = 'array';
    protected $protectFields    = true;
    protected $allowedFields    = [
        'submission_id', 'user_id', 'action', 'old_status', 'new_status', 'keterangan',
    ];

    protected $useTimestamps = true;
    protected $dateFormat    = 'datetime';
    protected $createdField  = 'created_at';
    protected $updatedField  = '';

    public function getBySubmission(int $submissionId): array
    {
        return $this->select('submission_logs.*, users.nama AS actor_nama')
            ->join('users', 'users.id = submission_logs.user_id', 'left')
            ->where('submission_id', $submissionId)
            ->orderBy('submission_logs.created_at', 'DESC')
            ->findAll();
    }

    public function log(int $submissionId, int $userId, string $action, ?string $oldStatus, ?string $newStatus, ?string $keterangan = null): void
    {
        $this->insert([
            'submission_id' => $submissionId,
            'user_id'       => $userId,
            'action'        => $action,
            'old_status'    => $oldStatus,
            'new_status'    => $newStatus,
            'keterangan'    => $keterangan,
        ]);
    }

    /**
     * Recent activity for admin dashboard (global log feed).
     *
     * @return list<array<string, mixed>>
     */
    public function getRecentForAdmin(int $limit = 10): array
    {
        return $this->select('submission_logs.*, users.nama AS actor_nama, submissions.judul AS submission_judul, submissions.nomor_pengajuan')
            ->join('users', 'users.id = submission_logs.user_id', 'left')
            ->join('submissions', 'submissions.id = submission_logs.submission_id', 'left')
            ->orderBy('submission_logs.created_at', 'DESC')
            ->limit($limit)
            ->findAll();
    }
}
