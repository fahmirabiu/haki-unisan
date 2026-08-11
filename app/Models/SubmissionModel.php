<?php

namespace App\Models;

use CodeIgniter\Model;

class SubmissionModel extends Model
{
    protected $table            = 'submissions';
    protected $primaryKey       = 'id';
    protected $useAutoIncrement = true;
    protected $returnType       = 'array';
    protected $useSoftDeletes   = false;
    protected $protectFields    = true;
    protected $allowedFields    = [
        'user_id', 'advisor_id', 'study_program_id', 'nomor_pengajuan',
        'judul', 'jenis_haki', 'deskripsi', 'file_path', 'image_path',
        'status', 'catatan_revisi', 'submitted_at', 'approved_at',
    ];

    protected bool $allowEmptyInserts = false;
    protected bool $updateOnlyChanged = true;

    protected $useTimestamps = true;
    protected $dateFormat    = 'datetime';
    protected $createdField  = 'created_at';
    protected $updatedField  = 'updated_at';

    protected $validationRules = [
        'judul'      => 'required|min_length[5]|max_length[255]',
        'jenis_haki' => 'required|in_list[hak_cipta,paten,merek_dagang,desain_industri,rahasia_dagang]',
        'deskripsi'  => 'required|min_length[20]',
    ];

    protected $validationMessages = [
        'judul' => [
            'required'   => 'Judul karya wajib diisi.',
            'min_length' => 'Judul minimal 5 karakter.',
        ],
        'jenis_haki' => [
            'required' => 'Jenis HAKI wajib dipilih.',
            'in_list'  => 'Jenis HAKI tidak valid.',
        ],
        'deskripsi' => [
            'required'   => 'Deskripsi wajib diisi.',
            'min_length' => 'Deskripsi minimal 20 karakter.',
        ],
    ];

    public function generateNomorPengajuan(): string
    {
        do {
            $nomor = 'HAKI-' . date('Y') . '-' . strtoupper(substr(bin2hex(random_bytes(4)), 0, 6));
            $exists = $this->where('nomor_pengajuan', $nomor)->first();
        } while ($exists !== null);

        return $nomor;
    }

    public function getWithRelations(int $id): ?array
    {
        return $this->select('submissions.*, users.nama AS pemohon_nama, users.email AS pemohon_email, users.nim_nidn AS pemohon_nim, study_programs.nama AS prodi_nama, advisor.nama AS advisor_nama')
            ->join('users', 'users.id = submissions.user_id', 'left')
            ->join('study_programs', 'study_programs.id = submissions.study_program_id', 'left')
            ->join('users AS advisor', 'advisor.id = submissions.advisor_id', 'left')
            ->where('submissions.id', $id)
            ->first();
    }

    public function getByUser(int $userId): array
    {
        return $this->where('user_id', $userId)
            ->orderBy('created_at', 'DESC')
            ->findAll();
    }

    public function getAllWithUser(): array
    {
        return $this->select('submissions.*, users.nama AS pemohon_nama')
            ->join('users', 'users.id = submissions.user_id', 'left')
            ->orderBy('submissions.created_at', 'DESC')
            ->findAll();
    }

    public function countByUserAndStatus(int $userId, ?string $status = null): int
    {
        $builder = $this->where('user_id', $userId);

        if ($status !== null) {
            $builder->where('status', $status);
        }

        return $builder->countAllResults();
    }

    public function countInProgress(int $userId): int
    {
        return $this->where('user_id', $userId)
            ->whereIn('status', ['diajukan', 'review_dosen', 'review_admin', 'revisi'])
            ->countAllResults();
    }

    /**
     * Count submissions in pipeline (admin dashboard).
     */
    public function countPipeline(): int
    {
        return $this->whereIn('status', ['diajukan', 'review_dosen', 'review_admin', 'revisi'])
            ->countAllResults();
    }

    /**
     * Monthly submission counts for chart (last N months).
     *
     * @return array{labels: list<string>, values: list<int>}
     */
    public function getLastMonthsSubmissionCounts(int $count = 6): array
    {
        $labels = [];
        $keys   = [];
        for ($i = $count - 1; $i >= 0; $i--) {
            $ts = strtotime('-' . $i . ' months');
            $ym = date('Y-m', $ts);
            $keys[]   = $ym;
            $labels[] = date('M y', $ts);
        }

        $minDate = date('Y-m-01 00:00:00', strtotime('-' . ($count - 1) . ' months'));

        $rows = $this->db->query(
            'SELECT DATE_FORMAT(created_at, ?) AS ym, COUNT(*) AS c FROM ' . $this->table . ' WHERE created_at >= ? GROUP BY ym ORDER BY ym ASC',
            ['%Y-%m', $minDate]
        )->getResultArray();

        $map = [];
        foreach ($rows as $row) {
            $map[$row['ym']] = (int) $row['c'];
        }

        $values = [];
        foreach ($keys as $k) {
            $values[] = $map[$k] ?? 0;
        }

        return ['labels' => $labels, 'values' => $values];
    }

    /**
     * Count per status for dashboard charts.
     *
     * @return array<string, int>
     */
    public function getStatusCounts(): array
    {
        $defaults = [
            'draft'        => 0,
            'diajukan'     => 0,
            'review_dosen' => 0,
            'review_admin' => 0,
            'revisi'       => 0,
            'disetujui'    => 0,
            'ditolak'      => 0,
        ];

        $rows = $this->db->table($this->table)
            ->select('status, COUNT(*) AS c', false)
            ->groupBy('status')
            ->get()
            ->getResultArray();

        foreach ($rows as $row) {
            if (isset($defaults[$row['status']])) {
                $defaults[$row['status']] = (int) $row['c'];
            }
        }

        return $defaults;
    }

    /**
     * Pengajuan per fakultas (berdasarkan fakultas pemohon).
     *
     * @return array{labels: list<string>, values: list<int>}
     */
    public function getSubmissionCountsByFaculty(int $limit = 8): array
    {
        $lim = (int) $limit;

        $sql = "SELECT COALESCE(f.nama, 'Tanpa fakultas') AS faculty_name, COUNT(s.id) AS total
            FROM {$this->table} s
            INNER JOIN users u ON u.id = s.user_id
            LEFT JOIN faculties f ON f.id = u.faculty_id
            GROUP BY COALESCE(f.id, 0), COALESCE(f.nama, 'Tanpa fakultas')
            ORDER BY total DESC
            LIMIT {$lim}";

        $rows = $this->db->query($sql)->getResultArray();

        $labels = [];
        $values = [];
        foreach ($rows as $row) {
            $labels[] = (string) $row['faculty_name'];
            $values[] = (int) $row['total'];
        }

        return ['labels' => $labels, 'values' => $values];
    }
}
