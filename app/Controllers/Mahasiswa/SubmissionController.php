<?php

namespace App\Controllers\Mahasiswa;

use App\Controllers\BaseController;
use App\Libraries\SubmissionUpload;
use App\Models\SubmissionLogModel;
use App\Models\SubmissionModel;
use App\Models\UserModel;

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
        $userId      = (int) session('user_id');
        $submissions = $this->submissionModel->getByUser($userId);

        return view('submissions/index', [
            'title'       => 'Pengajuan HAKI Saya',
            'submissions' => $submissions,
            'role'        => 'mahasiswa',
        ]);
    }

    public function create()
    {
        return view('submissions/form', [
            'title'      => 'Tambah Pengajuan HAKI',
            'submission' => null,
            'role'       => 'mahasiswa',
        ]);
    }

    public function store()
    {
        $rules = [
            'judul'      => 'required|min_length[5]|max_length[255]',
            'jenis_haki' => 'required|in_list[hak_cipta,paten,merek_dagang,desain_industri,rahasia_dagang]',
            'deskripsi'  => 'required|min_length[20]',
            'pdf_file'   => 'uploaded[pdf_file]|max_size[pdf_file,5120]|ext_in[pdf_file,pdf]|mime_in[pdf_file,application/pdf]',
        ];

        $imageFile = $this->request->getFile('image_file');
        if ($imageFile !== null && $imageFile->getName() !== '') {
            $rules['image_file'] = 'max_size[image_file,2048]|ext_in[image_file,jpg,jpeg,png,webp]|is_image[image_file]';
        }

        if (! $this->validate($rules)) {
            return redirect()->back()->withInput()->with('errors', $this->validator->getErrors());
        }

        $userModel = new UserModel();
        $user      = $userModel->find(session('user_id'));

        $pdfPath   = $this->upload->uploadPdf($this->request->getFile('pdf_file'));
        $imagePath = $this->upload->uploadImage($this->request->getFile('image_file'));

        if ($pdfPath === null) {
            return redirect()->back()->withInput()->with('error', 'Gagal mengupload file PDF.');
        }

        $data = [
            'user_id'          => session('user_id'),
            'study_program_id' => $user['study_program_id'] ?? null,
            'nomor_pengajuan'  => $this->submissionModel->generateNomorPengajuan(),
            'judul'            => $this->request->getPost('judul'),
            'jenis_haki'       => $this->request->getPost('jenis_haki'),
            'deskripsi'        => $this->request->getPost('deskripsi'),
            'file_path'        => $pdfPath,
            'image_path'       => $imagePath,
            'status'           => 'draft',
        ];

        $id = $this->submissionModel->insert($data);

        $this->logModel->log($id, session('user_id'), 'created', null, 'draft', 'Pengajuan HAKI dibuat');

        return redirect()->to(pengajuan_url('mahasiswa'))
            ->with('success', 'Pengajuan HAKI berhasil ditambahkan.');
    }

    public function show(int $id)
    {
        $submission = $this->getOwnedSubmission($id);

        if ($submission === null) {
            return redirect()->to(pengajuan_url('mahasiswa'))->with('error', 'Pengajuan tidak ditemukan.');
        }

        $logs = $this->logModel->getBySubmission($id);

        return view('submissions/show', [
            'title'      => 'Detail Pengajuan HAKI',
            'submission' => $submission,
            'logs'       => $logs,
            'role'       => 'mahasiswa',
        ]);
    }

    public function edit(int $id)
    {
        $submission = $this->getOwnedSubmission($id);

        if ($submission === null) {
            return redirect()->to(pengajuan_url('mahasiswa'))->with('error', 'Pengajuan tidak ditemukan.');
        }

        if (! submission_editable($submission['status'])) {
            return redirect()->to(pengajuan_url('mahasiswa', (string) $id))
                ->with('error', 'Pengajuan tidak dapat diedit pada status saat ini.');
        }

        return view('submissions/form', [
            'title'      => 'Edit Pengajuan HAKI',
            'submission' => $submission,
            'role'       => 'mahasiswa',
        ]);
    }

    public function update(int $id)
    {
        $submission = $this->getOwnedSubmission($id);

        if ($submission === null) {
            return redirect()->to(pengajuan_url('mahasiswa'))->with('error', 'Pengajuan tidak ditemukan.');
        }

        if (! submission_editable($submission['status'])) {
            return redirect()->to(pengajuan_url('mahasiswa', (string) $id))
                ->with('error', 'Pengajuan tidak dapat diedit pada status saat ini.');
        }

        $rules = [
            'judul'      => 'required|min_length[5]|max_length[255]',
            'jenis_haki' => 'required|in_list[hak_cipta,paten,merek_dagang,desain_industri,rahasia_dagang]',
            'deskripsi'  => 'required|min_length[20]',
        ];

        $pdfFile = $this->request->getFile('pdf_file');
        if ($pdfFile !== null && $pdfFile->getName() !== '') {
            $rules['pdf_file'] = 'max_size[pdf_file,5120]|ext_in[pdf_file,pdf]|mime_in[pdf_file,application/pdf]';
        }

        $imageFile = $this->request->getFile('image_file');
        if ($imageFile !== null && $imageFile->getName() !== '') {
            $rules['image_file'] = 'max_size[image_file,2048]|ext_in[image_file,jpg,jpeg,png,webp]|is_image[image_file]';
        }

        if (! $this->validate($rules)) {
            return redirect()->back()->withInput()->with('errors', $this->validator->getErrors());
        }

        $data = [
            'judul'      => $this->request->getPost('judul'),
            'jenis_haki' => $this->request->getPost('jenis_haki'),
            'deskripsi'  => $this->request->getPost('deskripsi'),
        ];

        $pdfFile = $this->request->getFile('pdf_file');
        if ($pdfFile !== null && $pdfFile->isValid() && ! $pdfFile->hasMoved()) {
            $this->upload->deleteFile($submission['file_path']);
            $data['file_path'] = $this->upload->uploadPdf($pdfFile);
        }

        $imageFile = $this->request->getFile('image_file');
        if ($imageFile !== null && $imageFile->isValid() && ! $imageFile->hasMoved()) {
            $this->upload->deleteFile($submission['image_path']);
            $data['image_path'] = $this->upload->uploadImage($imageFile);
        }

        $this->submissionModel->update($id, $data);
        $this->logModel->log($id, session('user_id'), 'updated', $submission['status'], $submission['status'], 'Data pengajuan diperbarui');

        return redirect()->to(pengajuan_url('mahasiswa', (string) $id))
            ->with('success', 'Pengajuan HAKI berhasil diperbarui.');
    }

    public function delete(int $id)
    {
        $submission = $this->getOwnedSubmission($id);

        if ($submission === null) {
            return redirect()->to(pengajuan_url('mahasiswa'))->with('error', 'Pengajuan tidak ditemukan.');
        }

        if (! submission_deletable($submission['status'])) {
            return redirect()->to(pengajuan_url('mahasiswa'))
                ->with('error', 'Hanya pengajuan berstatus draft yang dapat dihapus.');
        }

        $this->upload->deleteFile($submission['file_path']);
        $this->upload->deleteFile($submission['image_path']);
        $this->submissionModel->delete($id);

        return redirect()->to(pengajuan_url('mahasiswa'))
            ->with('success', 'Pengajuan HAKI berhasil dihapus.');
    }

    public function submit(int $id)
    {
        $submission = $this->getOwnedSubmission($id);

        if ($submission === null) {
            return redirect()->to(pengajuan_url('mahasiswa'))->with('error', 'Pengajuan tidak ditemukan.');
        }

        if (! in_array($submission['status'], ['draft', 'revisi'], true)) {
            return redirect()->to(pengajuan_url('mahasiswa', (string) $id))
                ->with('error', 'Pengajuan tidak dapat diajukan pada status saat ini.');
        }

        if (empty($submission['file_path'])) {
            return redirect()->to(pengajuan_url('mahasiswa', (string) $id))
                ->with('error', 'Dokumen PDF wajib dilampirkan sebelum diajukan.');
        }

        $oldStatus = $submission['status'];

        $this->submissionModel->update($id, [
            'status'       => 'diajukan',
            'submitted_at' => date('Y-m-d H:i:s'),
        ]);

        $this->logModel->log($id, session('user_id'), 'submitted', $oldStatus, 'diajukan', 'Pengajuan dikirim untuk review');

        return redirect()->to(pengajuan_url('mahasiswa', (string) $id))
            ->with('success', 'Pengajuan HAKI berhasil dikirim.');
    }

    protected function getOwnedSubmission(int $id): ?array
    {
        $submission = $this->submissionModel->getWithRelations($id);

        if ($submission === null || (int) $submission['user_id'] !== (int) session('user_id')) {
            return null;
        }

        return $submission;
    }
}
