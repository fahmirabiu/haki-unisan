<?php

namespace App\Controllers\Dosen;

use App\Controllers\BaseController;
use App\Models\SubmissionLogModel;
use App\Models\SubmissionModel;

class SubmissionController extends BaseController
{
    protected SubmissionModel $submissionModel;
    protected SubmissionLogModel $logModel;

    public function initController(\CodeIgniter\HTTP\RequestInterface $request, \CodeIgniter\HTTP\ResponseInterface $response, \Psr\Log\LoggerInterface $logger)
    {
        parent::initController($request, $response, $logger);
        $this->submissionModel = new SubmissionModel();
        $this->logModel        = new SubmissionLogModel();
    }

    public function index()
    {
        $submissions = $this->submissionModel
            ->select('submissions.*, users.nama AS pemohon_nama')
            ->join('users', 'users.id = submissions.user_id', 'left')
            ->whereIn('submissions.status', ['diajukan', 'review_dosen', 'revisi'])
            ->orderBy('submissions.created_at', 'DESC')
            ->findAll();

        return view('submissions/index', [
            'title'       => 'Review Pengajuan HAKI',
            'submissions' => $submissions,
            'role'        => 'dosen',
        ]);
    }

    public function show(int $id)
    {
        $submission = $this->submissionModel->getWithRelations($id);

        if ($submission === null) {
            return redirect()->to(pengajuan_url('dosen'))->with('error', 'Pengajuan tidak ditemukan.');
        }

        return view('submissions/show', [
            'title'      => 'Detail Pengajuan HAKI',
            'submission' => $submission,
            'logs'       => $this->logModel->getBySubmission($id),
            'role'       => 'dosen',
        ]);
    }

    public function updateStatus(int $id)
    {
        $submission = $this->submissionModel->find($id);

        if ($submission === null) {
            return redirect()->to(pengajuan_url('dosen'))->with('error', 'Pengajuan tidak ditemukan.');
        }

        $rules = [
            'status'         => 'required|in_list[review_dosen,review_admin,revisi,ditolak]',
            'catatan_revisi' => 'permit_empty|max_length[1000]',
        ];

        if (! $this->validate($rules)) {
            return redirect()->back()->with('errors', $this->validator->getErrors());
        }

        $newStatus = $this->request->getPost('status');
        $oldStatus = $submission['status'];

        $this->submissionModel->update($id, [
            'status'         => $newStatus,
            'catatan_revisi' => $this->request->getPost('catatan_revisi'),
            'advisor_id'     => session('user_id'),
        ]);

        $action = match ($newStatus) {
            'revisi'  => 'revision_requested',
            'ditolak' => 'rejected',
            default   => 'reviewed',
        };

        $this->logModel->log(
            $id,
            session('user_id'),
            $action,
            $oldStatus,
            $newStatus,
            $this->request->getPost('catatan_revisi')
        );

        return redirect()->to(pengajuan_url('dosen', (string) $id))
            ->with('success', 'Review pengajuan berhasil disimpan.');
    }
}
