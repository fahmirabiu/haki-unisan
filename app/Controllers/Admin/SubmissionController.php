<?php

namespace App\Controllers\Admin;

use App\Controllers\BaseController;
use App\Libraries\SubmissionUpload;
use App\Models\InventoryModel;
use App\Models\SubmissionLogModel;
use App\Models\SubmissionModel;
use App\Services\InventoriService;

class SubmissionController extends BaseController
{
    protected SubmissionModel $submissionModel;
    protected SubmissionLogModel $logModel;
    protected SubmissionUpload $upload;

    public function initController(\CodeIgniter\HTTP\RequestInterface $request, \CodeIgniter\HTTP\ResponseInterface $response, \Psr\Log\LoggerInterface $logger)
    {
        parent::initController($request, $response, $logger);
        $this->submissionModel = new SubmissionModel();
        $this->logModel        = new SubmissionLogModel();
        $this->upload          = new SubmissionUpload();
    }

    public function index()
    {
        return view('admin/pengajuan/index', [
            'title'       => 'Semua Pengajuan HAKI',
            'submissions' => $this->submissionModel->getAllWithUser(),
        ]);
    }

    public function show(int $id)
    {
        $submission = $this->submissionModel->getWithRelations($id);

        if ($submission === null) {
            return redirect()->to(pengajuan_url('admin'))->with('error', 'Pengajuan tidak ditemukan.');
        }

        $inventoriExists = (new InventoriService())->existsForSubmission($id);
        $inventoriRow    = null;
        if ($inventoriExists) {
            $inventoriRow = (new InventoryModel())->where('submission_id', $id)->first();
        }

        return view('admin/pengajuan/show', [
            'title'           => 'Detail Pengajuan HAKI',
            'submission'      => $submission,
            'logs'            => $this->logModel->getBySubmission($id),
            'inventoriExists' => $inventoriExists,
            'inventoriRow'    => $inventoriRow,
        ]);
    }

    public function updateStatus(int $id)
    {
        $submission = $this->submissionModel->find($id);

        if ($submission === null) {
            return redirect()->to(pengajuan_url('admin'))->with('error', 'Pengajuan tidak ditemukan.');
        }

        $rules = [
            'status'         => 'required|in_list[diajukan,review_dosen,review_admin,revisi,disetujui,terdaftar_djki,sertifikat_terbit,ditolak]',
            'catatan_revisi' => 'permit_empty|max_length[1000]',
        ];

        if (! $this->validate($rules)) {
            return redirect()->back()->with('errors', $this->validator->getErrors());
        }

        $newStatus = $this->request->getPost('status');
        $oldStatus = $submission['status'];

        $updateData = [
            'status'         => $newStatus,
            'catatan_revisi' => $this->request->getPost('catatan_revisi'),
        ];

        if (in_array($newStatus, ['disetujui', 'terdaftar_djki', 'sertifikat_terbit'], true)) {
            $updateData['approved_at'] = date('Y-m-d H:i:s');
        }

        $this->submissionModel->update($id, $updateData);

        $action = match ($newStatus) {
            'disetujui', 'terdaftar_djki', 'sertifikat_terbit' => 'approved',
            'ditolak'   => 'rejected',
            'revisi'    => 'revision_requested',
            default     => 'reviewed',
        };

        $this->logModel->log(
            $id,
            session('user_id'),
            $action,
            $oldStatus,
            $newStatus,
            $this->request->getPost('catatan_revisi')
        );

        $flash = 'Status pengajuan berhasil diperbarui.';
        if (in_array($newStatus, ['terdaftar_djki', 'sertifikat_terbit'], true)
            && $this->request->getPost('auto_inventori') === '1') {
            $service = new InventoriService();
            if (! $service->existsForSubmission($id)) {
                $invId = $service->createFromSubmission($id);
                if ($invId) {
                    $flash .= ' Data otomatis ditambahkan ke Inventori HAKI.';
                }
            }
        }

        return redirect()->to(pengajuan_url('admin', (string) $id))
            ->with('success', $flash);
    }

    public function delete(int $id)
    {
        $submission = $this->submissionModel->find($id);

        if ($submission === null) {
            return redirect()->to(pengajuan_url('admin'))->with('error', 'Pengajuan tidak ditemukan.');
        }

        $this->upload->deleteFile($submission['file_path']);
        $this->upload->deleteFile($submission['image_path']);
        $this->submissionModel->delete($id);

        return redirect()->to(pengajuan_url('admin'))
            ->with('success', 'Pengajuan HAKI berhasil dihapus.');
    }
}
