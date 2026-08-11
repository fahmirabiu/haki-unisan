<?php

namespace App\Controllers\Admin;

use App\Controllers\BaseController;
use App\Models\SubmissionLogModel;
use App\Models\SubmissionModel;
use App\Models\UserModel;

class DashboardController extends BaseController
{
    public function index()
    {
        $submissionModel = new SubmissionModel();
        $userModel       = new UserModel();
        $logModel        = new SubmissionLogModel();

        $monthly       = $submissionModel->getLastMonthsSubmissionCounts(6);
        $statusCounts  = $submissionModel->getStatusCounts();
        $facultyCounts = $submissionModel->getSubmissionCountsByFaculty(8);

        $statusOrder = ['draft', 'diajukan', 'review_dosen', 'review_admin', 'revisi', 'disetujui', 'ditolak'];
        $statusLabels = [];
        $statusValues = [];
        foreach ($statusOrder as $st) {
            $statusLabels[] = status_label($st);
            $statusValues[] = (int) ($statusCounts[$st] ?? 0);
        }

        $facultyLabels = $facultyCounts['labels'];
        $facultyValues = $facultyCounts['values'];
        if ($facultyLabels === []) {
            $facultyLabels = ['Belum ada data'];
            $facultyValues = [0];
        }

        $chartsPayload = [
            'monthly' => [
                'labels' => $monthly['labels'],
                'values' => array_map(static fn ($v) => (int) $v, $monthly['values']),
            ],
            'status' => [
                'labels' => $statusLabels,
                'values' => $statusValues,
            ],
            'faculty' => [
                'labels' => $facultyLabels,
                'values' => array_map(static fn ($v) => (int) $v, $facultyValues),
            ],
        ];

        $stats = [
            'total_submissions' => (new SubmissionModel())->countAllResults(),
            'approved'          => (new SubmissionModel())->where('status', 'disetujui')->countAllResults(),
            'pipeline'          => (new SubmissionModel())->countPipeline(),
            'draft'             => (new SubmissionModel())->where('status', 'draft')->countAllResults(),
            'total_users'       => $userModel->countAllResults(),
        ];

        $recentActivity = $logModel->getRecentForAdmin(8);

        return view('admin/dashboard', [
            'title'          => 'Dashboard Admin — HAKI UIG',
            'stats'          => $stats,
            'recentActivity' => $recentActivity,
            'chartsPayload'  => $chartsPayload,
        ]);
    }
}
