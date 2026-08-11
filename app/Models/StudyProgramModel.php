<?php

namespace App\Models;

use CodeIgniter\Model;

class StudyProgramModel extends Model
{
    protected $table         = 'study_programs';
    protected $primaryKey    = 'id';
    protected $returnType    = 'array';
    protected $allowedFields = ['faculty_id', 'kode', 'nama', 'jenjang'];

    public function getOptions(?int $facultyId = null): array
    {
        $builder = $this->orderBy('nama', 'ASC');
        if ($facultyId !== null) {
            $builder->where('faculty_id', $facultyId);
        }
        $rows = $builder->findAll();
        $out  = [];
        foreach ($rows as $row) {
            $out[$row['id']] = $row['nama'];
        }

        return $out;
    }
}
