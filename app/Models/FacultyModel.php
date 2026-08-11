<?php

namespace App\Models;

use CodeIgniter\Model;

class FacultyModel extends Model
{
    protected $table         = 'faculties';
    protected $primaryKey    = 'id';
    protected $returnType    = 'array';
    protected $allowedFields = ['kode', 'nama'];

    public function getOptions(): array
    {
        $rows = $this->orderBy('nama', 'ASC')->findAll();
        $out  = [];
        foreach ($rows as $row) {
            $out[$row['id']] = $row['nama'];
        }

        return $out;
    }

    public function findSlugName(int $id): string
    {
        $row = $this->find($id);
        if ($row === null) {
            return 'umum';
        }
        $text = strtolower(trim($row['nama']));
        $text = preg_replace('/[^a-z0-9]+/', '-', $text) ?? 'umum';

        return trim($text, '-') ?: 'umum';
    }
}
