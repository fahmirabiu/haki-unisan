<?php

namespace App\Controllers\Mahasiswa;

use App\Controllers\BaseController;
use App\Models\SubmissionModel;

class DashboardController extends BaseController
{
    public function index()
    {
        $userId           = (int) session('user_id');
        $submissionModel  = new SubmissionModel();

        return view('mahasiswa/dashboard', [
            'title'       => 'Dashboard Mahasiswa - HAKI UIG',
            'total'       => $submissionModel->countByUserAndStatus($userId),
            'approved'    => $submissionModel->countByUserAndStatus($userId, 'disetujui'),
            'inProgress'  => $submissionModel->countInProgress($userId),
        ]);
    }
}
