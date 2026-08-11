<?php

namespace App\Models;

use CodeIgniter\Model;

class InventoryModel extends Model
{
    protected $table            = 'inventories';
    protected $primaryKey       = 'id';
    protected $useAutoIncrement = true;
    protected $returnType       = 'array';
    protected $protectFields    = true;
    protected $allowedFields    = [
        'submission_id', 'certificate_number', 'title', 'type', 'owner_name',
        'faculty_id', 'study_program_id', 'issue_date', 'expired_date',
        'certificate_file', 'application_letter_file', 'registration_proof_file',
        'supporting_files', 'document_path', 'document_link', 'status',
    ];

    protected $useTimestamps = true;
    protected $createdField  = 'created_at';
    protected $updatedField  = 'updated_at';

    protected function baseQuery()
    {
        return $this->select('inventories.*, faculties.nama AS faculty_nama, faculties.kode AS faculty_kode, study_programs.nama AS prodi_nama, submissions.nomor_pengajuan')
            ->join('faculties', 'faculties.id = inventories.faculty_id', 'left')
            ->join('study_programs', 'study_programs.id = inventories.study_program_id', 'left')
            ->join('submissions', 'submissions.id = inventories.submission_id', 'left');
    }

    public function getWithRelations(int $id): ?array
    {
        $row = $this->baseQuery()->where('inventories.id', $id)->first();
        if ($row !== null) {
            $row['supporting_files_list'] = $this->decodeSupporting($row['supporting_files'] ?? null);
        }

        return $row;
    }

    public function decodeSupporting(?string $json): array
    {
        if ($json === null || $json === '') {
            return [];
        }
        $decoded = json_decode($json, true);

        return is_array($decoded) ? $decoded : [];
    }

    /**
     * @param array<string, mixed> $filters
     */
    public function searchPaginated(array $filters, int $perPage = 15): array
    {
        $builder = $this->baseQuery();

        if (! empty($filters['q'])) {
            $q = $filters['q'];
            $builder->groupStart()
                ->like('inventories.title', $q)
                ->orLike('inventories.certificate_number', $q)
                ->orLike('inventories.owner_name', $q)
                ->groupEnd();
        }
        if (! empty($filters['faculty_id'])) {
            $builder->where('inventories.faculty_id', (int) $filters['faculty_id']);
        }
        if (! empty($filters['study_program_id'])) {
            $builder->where('inventories.study_program_id', (int) $filters['study_program_id']);
        }
        if (! empty($filters['year'])) {
            $builder->where('YEAR(inventories.issue_date)', (int) $filters['year']);
        }
        if (! empty($filters['type'])) {
            $builder->where('inventories.type', $filters['type']);
        }
        if (! empty($filters['status'])) {
            $builder->where('inventories.status', $filters['status']);
        }

        $sort = $filters['sort'] ?? 'issue_date';
        $dir  = strtoupper($filters['dir'] ?? 'DESC') === 'ASC' ? 'ASC' : 'DESC';
        $allowedSort = ['issue_date', 'title', 'certificate_number', 'created_at', 'type'];
        if (! in_array($sort, $allowedSort, true)) {
            $sort = 'issue_date';
        }
        $builder->orderBy('inventories.' . $sort, $dir);

        return [
            'items' => $builder->paginate($perPage),
            'pager' => $this->pager,
        ];
    }

    public function getAllForExport(array $filters = []): array
    {
        $builder = $this->baseQuery();
        if (! empty($filters['ids']) && is_array($filters['ids'])) {
            $builder->whereIn('inventories.id', array_map('intval', $filters['ids']));
        } else {
            if (! empty($filters['faculty_id'])) {
                $builder->where('inventories.faculty_id', (int) $filters['faculty_id']);
            }
            if (! empty($filters['year'])) {
                $builder->where('YEAR(inventories.issue_date)', (int) $filters['year']);
            }
            if (! empty($filters['type'])) {
                $builder->where('inventories.type', $filters['type']);
            }
        }
        $builder->orderBy('inventories.issue_date', 'DESC');

        return $builder->findAll();
    }

    public function countByType(): array
    {
        $defaults = array_fill_keys(array_keys(inventori_type_options()), 0);
        $rows     = $this->select('type, COUNT(*) AS c', false)->groupBy('type')->findAll();
        foreach ($rows as $row) {
            if (isset($defaults[$row['type']])) {
                $defaults[$row['type']] = (int) $row['c'];
            }
        }

        return $defaults;
    }

    public function countByFaculty(): array
    {
        return $this->db->table($this->table . ' i')
            ->select('f.nama AS label, COUNT(i.id) AS total', false)
            ->join('faculties f', 'f.id = i.faculty_id', 'left')
            ->groupBy('f.id, f.nama')
            ->orderBy('total', 'DESC')
            ->get()
            ->getResultArray();
    }

    public function countByYear(int $years = 5): array
    {
        $labels = [];
        $keys   = [];
        for ($i = $years - 1; $i >= 0; $i--) {
            $y        = (int) date('Y') - $i;
            $keys[]   = (string) $y;
            $labels[] = (string) $y;
        }

        $rows = $this->select('YEAR(issue_date) AS y, COUNT(*) AS c', false)
            ->where('issue_date IS NOT NULL')
            ->where('YEAR(issue_date) >=', (int) $keys[0])
            ->groupBy('y')
            ->findAll();

        $map = [];
        foreach ($rows as $row) {
            $map[$row['y']] = (int) $row['c'];
        }

        $values = [];
        foreach ($keys as $k) {
            $values[] = $map[$k] ?? 0;
        }

        return ['labels' => $labels, 'values' => $values];
    }

    public function getDashboardStats(): array
    {
        $byType = $this->countByType();

        return [
            'total'           => $this->countAllResults(),
            'hak_cipta'       => $byType['hak_cipta'] ?? 0,
            'paten'           => $byType['paten'] ?? 0,
            'merek'           => $byType['merek'] ?? 0,
            'desain_industri' => $byType['desain_industri'] ?? 0,
            'rahasia_dagang'  => $byType['rahasia_dagang'] ?? 0,
            'aktif'           => $this->where('status', 'aktif')->countAllResults(),
            'arsip'           => $this->where('status', 'arsip')->countAllResults(),
        ];
    }
}
