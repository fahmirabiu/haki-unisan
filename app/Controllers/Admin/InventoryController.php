<?php

namespace App\Controllers\Admin;

use App\Controllers\BaseController;
use App\Libraries\InventoriUpload;
use App\Models\FacultyModel;
use App\Models\InventoryModel;
use App\Models\StudyProgramModel;
use App\Models\SubmissionLogModel;
use App\Models\SubmissionModel;
use App\Models\UserModel;
use App\Services\InventoriPdfService;
use App\Services\InventoriService;
use CodeIgniter\HTTP\RedirectResponse;
use ZipArchive;

class InventoryController extends BaseController
{
    protected InventoryModel $inventoryModel;
    protected FacultyModel $facultyModel;
    protected StudyProgramModel $prodiModel;
    protected InventoriUpload $upload;
    protected InventoriService $inventoriService;

    public function initController(\CodeIgniter\HTTP\RequestInterface $request, \CodeIgniter\HTTP\ResponseInterface $response, \Psr\Log\LoggerInterface $logger)
    {
        parent::initController($request, $response, $logger);
        $this->inventoryModel   = new InventoryModel();
        $this->facultyModel     = new FacultyModel();
        $this->prodiModel       = new StudyProgramModel();
        $this->upload           = new InventoriUpload();
        $this->inventoriService = new InventoriService();
    }

    public function dashboard()
    {
        $byFaculty = $this->inventoryModel->countByFaculty();
        $byYear    = $this->inventoryModel->countByYear(6);
        $byType    = $this->inventoryModel->countByType();

        return view('admin/inventori/dashboard', [
            'title'   => 'Dashboard Inventori HAKI',
            'stats'   => $this->inventoryModel->getDashboardStats(),
            'charts'  => [
                'faculty' => [
                    'labels' => array_column($byFaculty, 'label'),
                    'values' => array_map(static fn ($r) => (int) $r['total'], $byFaculty),
                ],
                'year' => $byYear,
                'type' => [
                    'labels' => array_values(inventori_type_options()),
                    'values' => array_values($byType),
                ],
            ],
        ]);
    }

    public function index()
    {
        $filters = [
            'q'                => $this->request->getGet('q'),
            'faculty_id'       => $this->request->getGet('faculty_id'),
            'study_program_id' => $this->request->getGet('study_program_id'),
            'year'             => $this->request->getGet('year'),
            'type'             => $this->request->getGet('type'),
            'status'           => $this->request->getGet('status'),
            'sort'             => $this->request->getGet('sort'),
            'dir'              => $this->request->getGet('dir'),
        ];

        $result = $this->inventoryModel->searchPaginated($filters, 12);

        return view('admin/inventori/index', [
            'title'      => 'Data HAKI Terdaftar',
            'inventories'=> $result['items'],
            'pager'      => $result['pager'],
            'filters'    => $filters,
            'faculties'  => $this->facultyModel->getOptions(),
            'programs'   => $this->prodiModel->getOptions($filters['faculty_id'] ? (int) $filters['faculty_id'] : null),
        ]);
    }

    public function reports()
    {
        return view('admin/inventori/reports', [
            'title'     => 'Laporan Inventori HAKI',
            'faculties' => $this->facultyModel->getOptions(),
            'byFaculty' => $this->inventoryModel->countByFaculty(),
            'byType'    => $this->inventoryModel->countByType(),
            'byYear'    => $this->inventoryModel->countByYear(8),
        ]);
    }

    public function show(int $id)
    {
        $item = $this->inventoryModel->getWithRelations($id);
        if ($item === null) {
            return redirect()->to(inventori_url('data'))->with('error', 'Data inventori tidak ditemukan.');
        }

        $logs = [];
        if (! empty($item['submission_id'])) {
            $logs = (new SubmissionLogModel())->getBySubmission((int) $item['submission_id']);
        }

        return view('admin/inventori/show', [
            'title' => 'Detail Inventori HAKI',
            'item'  => $item,
            'logs'  => $logs,
        ]);
    }

    public function edit(int $id)
    {
        $item = $this->inventoryModel->find($id);
        if ($item === null) {
            return redirect()->to(inventori_url('data'))->with('error', 'Data tidak ditemukan.');
        }

        return view('admin/inventori/form', [
            'title'     => 'Edit Inventori HAKI',
            'item'      => $this->inventoryModel->getWithRelations($id),
            'faculties' => $this->facultyModel->getOptions(),
            'programs'  => $this->prodiModel->getOptions($item['faculty_id'] ?? null),
        ]);
    }

    public function update(int $id)
    {
        $item = $this->inventoryModel->find($id);
        if ($item === null) {
            return redirect()->to(inventori_url('data'))->with('error', 'Data tidak ditemukan.');
        }

        $rules = [
            'certificate_number' => "required|is_unique[inventories.certificate_number,id,{$id}]",
            'title'              => 'required|min_length[5]',
            'type'               => 'required|in_list[hak_cipta,paten,merek,desain_industri,rahasia_dagang]',
            'owner_name'         => 'required',
            'issue_date'         => 'required|valid_date[Y-m-d]',
            'status'             => 'required|in_list[aktif,akan_kadaluarsa,kadaluarsa,arsip]',
        ];
        if (! $this->validate($rules)) {
            return redirect()->back()->withInput()->with('errors', $this->validator->getErrors());
        }

        if ($uploadRedirect = $this->validateUploads(false)) {
            return $uploadRedirect;
        }

        $facultyId = $this->request->getPost('faculty_id') ?: null;
        $year      = (int) date('Y', strtotime($this->request->getPost('issue_date')));
        $facSlug   = $facultyId ? $this->facultyModel->findSlugName((int) $facultyId) : 'umum';
        $typeSlug  = $this->upload->slugify($this->request->getPost('type'));
        $folder    = $this->upload->buildFolder($year, $facSlug, $typeSlug);

        $data = [
            'certificate_number' => $this->request->getPost('certificate_number'),
            'title'              => $this->request->getPost('title'),
            'type'               => $this->request->getPost('type'),
            'owner_name'         => $this->request->getPost('owner_name'),
            'faculty_id'         => $facultyId,
            'study_program_id'   => $this->request->getPost('study_program_id') ?: null,
            'issue_date'         => $this->request->getPost('issue_date'),
            'expired_date'       => $this->request->getPost('expired_date') ?: null,
            'status'             => $this->request->getPost('status'),
            'document_link'      => $this->request->getPost('document_link'),
            'document_path'      => $folder,
        ];

        $data = $this->mergeUploads($data, $folder, $item);

        $this->inventoryModel->update($id, $data);

        return redirect()->to(inventori_url((string) $id))->with('success', 'Inventori HAKI berhasil diperbarui.');
    }

    public function create()
    {
        return view('admin/inventori/form', [
            'title'     => 'Tambah Inventori HAKI',
            'item'      => null,
            'faculties' => $this->facultyModel->getOptions(),
            'programs'  => $this->prodiModel->getOptions(),
        ]);
    }

    public function store()
    {
        $rules = [
            'certificate_number' => 'required|is_unique[inventories.certificate_number]',
            'title'              => 'required|min_length[5]',
            'type'               => 'required|in_list[hak_cipta,paten,merek,desain_industri,rahasia_dagang]',
            'owner_name'         => 'required',
            'issue_date'         => 'required|valid_date[Y-m-d]',
        ];
        if (! $this->validate($rules)) {
            return redirect()->back()->withInput()->with('errors', $this->validator->getErrors());
        }

        if ($uploadRedirect = $this->validateUploads(true)) {
            return $uploadRedirect;
        }

        $facultyId = $this->request->getPost('faculty_id') ?: null;
        $year      = (int) date('Y', strtotime($this->request->getPost('issue_date')));
        $facSlug   = $facultyId ? $this->facultyModel->findSlugName((int) $facultyId) : 'umum';
        $typeSlug  = $this->upload->slugify($this->request->getPost('type'));
        $folder    = $this->upload->buildFolder($year, $facSlug, $typeSlug);

        $data = [
            'submission_id'      => $this->request->getPost('submission_id') ?: null,
            'certificate_number' => $this->request->getPost('certificate_number'),
            'title'              => $this->request->getPost('title'),
            'type'               => $this->request->getPost('type'),
            'owner_name'         => $this->request->getPost('owner_name'),
            'faculty_id'         => $facultyId,
            'study_program_id'   => $this->request->getPost('study_program_id') ?: null,
            'issue_date'         => $this->request->getPost('issue_date'),
            'expired_date'       => $this->request->getPost('expired_date') ?: null,
            'status'             => $this->request->getPost('status') ?: 'aktif',
            'document_link'      => $this->request->getPost('document_link'),
            'document_path'      => $folder,
        ];

        $data = $this->mergeUploads($data, $folder, null);
        $id   = $this->inventoryModel->insert($data);

        return redirect()->to(inventori_url((string) $id))->with('success', 'Inventori HAKI berhasil ditambahkan.');
    }

    public function addFromSubmission(int $submissionId)
    {
        $submission = (new SubmissionModel())->getWithRelations($submissionId);
        if ($submission === null) {
            return redirect()->back()->with('error', 'Pengajuan tidak ditemukan.');
        }

        if ($this->inventoriService->existsForSubmission($submissionId)) {
            $existing = $this->inventoryModel->where('submission_id', $submissionId)->first();

            return redirect()->to(inventori_url((string) $existing['id']))
                ->with('error', 'Pengajuan ini sudah ada di inventori.');
        }

        $userModel = new UserModel();
        $user      = $userModel->find($submission['user_id']);
        $facultyId = $user['faculty_id'] ?? null;

        $id = $this->inventoriService->createFromSubmission($submissionId, [
            'owner_name' => $submission['pemohon_nama'] ?? $user['nama'] ?? '-',
            'faculty_id' => $facultyId,
        ]);

        if ($id === false) {
            return redirect()->back()->with('error', 'Gagal menambahkan ke inventori.');
        }

        if (in_array($submission['status'], ['terdaftar_djki', 'sertifikat_terbit'], true) === false) {
            (new SubmissionModel())->update($submissionId, ['status' => 'terdaftar_djki']);
        }

        return redirect()->to(inventori_url((string) $id) . '/edit')
            ->with('success', 'Data masuk inventori. Lengkapi nomor sertifikat dan unggah dokumen.');
    }

    public function downloadFile(string $encoded)
    {
        $relative = str_replace('|', DIRECTORY_SEPARATOR, rawurldecode($encoded));
        $path     = $this->upload->absolutePath($relative);
        if ($path === null) {
            return redirect()->back()->with('error', 'File tidak ditemukan.');
        }

        return $this->response->download($path, null);
    }

    public function downloadCertificate(int $id)
    {
        $item = $this->inventoryModel->find($id);
        if ($item === null || empty($item['certificate_file'])) {
            return redirect()->back()->with('error', 'Sertifikat belum diunggah.');
        }
        $path = $this->upload->absolutePath($item['certificate_file']);
        if ($path === null) {
            return redirect()->back()->with('error', 'File sertifikat tidak ditemukan.');
        }

        return $this->response->download($path, null);
    }

    public function downloadAll(int $id)
    {
        $item = $this->inventoryModel->getWithRelations($id);
        if ($item === null) {
            return redirect()->back()->with('error', 'Data tidak ditemukan.');
        }

        return $this->zipInventories([$item], 'inventori_' . $item['certificate_number'] . '.zip');
    }

    public function bulk()
    {
        $action = $this->request->getPost('bulk_action');
        $ids    = $this->request->getPost('ids') ?? [];
        if (! is_array($ids) || $ids === []) {
            return redirect()->back()->with('error', 'Pilih minimal satu data.');
        }
        $ids = array_map('intval', $ids);

        $items = $this->inventoryModel->getAllForExport(['ids' => $ids]);

        return match ($action) {
            'download' => $this->zipInventories($items, 'inventori_terpilih_' . date('Ymd_His') . '.zip'),
            'export_excel' => $this->exportCsv($items, 'inventori_export_' . date('Ymd') . '.csv'),
            'export_pdf' => $this->exportPdfList($items, 'inventori_terpilih_' . date('Ymd_His') . '.pdf'),
            'print' => $this->exportPrint($items, false),
            'archive' => $this->bulkArchive($ids),
            default => redirect()->back()->with('error', 'Aksi tidak valid.'),
        };
    }

    public function exportReport()
    {
        $type = $this->request->getGet('format') ?? 'excel';
        $filters = [
            'faculty_id' => $this->request->getGet('faculty_id'),
            'year'       => $this->request->getGet('year'),
            'type'       => $this->request->getGet('type'),
        ];
        $items = $this->inventoryModel->getAllForExport($filters);

        if ($type === 'pdf') {
            return $this->exportPdfList($items, 'laporan_inventori_haki_' . date('Ymd') . '.pdf');
        }

        if ($type === 'print') {
            return $this->exportPrint($items, true);
        }

        return $this->exportCsv($items, 'laporan_inventori_haki_' . date('Ymd') . '.csv');
    }

    public function printDetail(int $id)
    {
        $item = $this->inventoryModel->getWithRelations($id);
        if ($item === null) {
            return redirect()->to(inventori_url('data'))->with('error', 'Data tidak ditemukan.');
        }

        return view('admin/inventori/print', [
            'title' => 'Cetak Inventori HAKI',
            'item'  => $item,
        ]);
    }

    public function exportDetailPdf(int $id)
    {
        $item = $this->inventoryModel->getWithRelations($id);
        if ($item === null) {
            return redirect()->to(inventori_url('data'))->with('error', 'Data tidak ditemukan.');
        }

        $safeName = preg_replace('/[^a-zA-Z0-9_-]/', '_', $item['certificate_number'] ?? 'inventori');

        return $this->exportPdfResponse(
            (new InventoriPdfService())->renderDetailReport($item),
            'inventori_' . $safeName . '.pdf',
        );
    }

    public function delete(int $id)
    {
        $item = $this->inventoryModel->find($id);
        if ($item === null) {
            return redirect()->to(inventori_url('data'))->with('error', 'Data inventori tidak ditemukan.');
        }

        $this->upload->deleteAllFilesForRecord($item);
        $this->inventoryModel->delete($id);

        return redirect()->to(inventori_url('data'))
            ->with('success', 'Inventori HAKI dan semua file terkait berhasil dihapus.');
    }

    protected function mergeUploads(array $data, string $folder, ?array $existing): array
    {
        $cert = $this->upload->store($this->request->getFile('certificate_file'), $folder, 'sertifikat');
        if ($cert !== null) {
            if ($existing) {
                $this->upload->deleteRelative($existing['certificate_file'] ?? null);
            }
            $data['certificate_file'] = $cert;
        } elseif ($existing) {
            $data['certificate_file'] = $existing['certificate_file'];
        }

        $letter = $this->upload->store($this->request->getFile('application_letter_file'), $folder, 'surat');
        if ($letter !== null) {
            if ($existing) {
                $this->upload->deleteRelative($existing['application_letter_file'] ?? null);
            }
            $data['application_letter_file'] = $letter;
        } elseif ($existing) {
            $data['application_letter_file'] = $existing['application_letter_file'];
        }

        $proof = $this->upload->store($this->request->getFile('registration_proof_file'), $folder, 'bukti');
        if ($proof !== null) {
            if ($existing) {
                $this->upload->deleteRelative($existing['registration_proof_file'] ?? null);
            }
            $data['registration_proof_file'] = $proof;
        } elseif ($existing) {
            $data['registration_proof_file'] = $existing['registration_proof_file'];
        }

        $supporting = $existing ? $this->inventoryModel->decodeSupporting($existing['supporting_files'] ?? null) : [];
        $files      = $this->request->getFileMultiple('supporting_files');
        if ($files !== null) {
            foreach ($files as $sf) {
                $stored = $this->upload->store($sf, $folder, 'pendukung');
                if ($stored !== null) {
                    $supporting[] = $stored;
                }
            }
        }
        $data['supporting_files'] = $supporting !== [] ? json_encode($supporting) : null;

        return $data;
    }

    protected function zipInventories(array $items, string $zipName)
    {
        if (! class_exists(ZipArchive::class)) {
            return redirect()->back()->with('error', 'Ekstensi ZipArchive tidak tersedia di server.');
        }

        $tmp = WRITEPATH . 'cache/' . uniqid('inv_', true) . '.zip';
        $zip = new ZipArchive();
        if ($zip->open($tmp, ZipArchive::CREATE | ZipArchive::OVERWRITE) !== true) {
            return redirect()->back()->with('error', 'Gagal membuat arsip ZIP.');
        }

        foreach ($items as $item) {
            $this->addItemFilesToZip($zip, $item);
        }
        $zip->close();

        return $this->response->download($tmp, $zipName)->setFileName($zipName);
    }

    protected function addItemFilesToZip(ZipArchive $zip, array $item): void
    {
        $prefix = preg_replace('/[^a-zA-Z0-9_-]/', '_', $item['certificate_number'] ?? 'item') . '/';
        $paths  = array_filter([
            $item['certificate_file'] ?? null,
            $item['application_letter_file'] ?? null,
            $item['registration_proof_file'] ?? null,
        ]);
        foreach ($this->inventoryModel->decodeSupporting($item['supporting_files'] ?? null) as $sp) {
            $paths[] = $sp;
        }
        foreach ($paths as $rel) {
            $abs = $this->upload->absolutePath($rel);
            if ($abs !== null) {
                $zip->addFile($abs, $prefix . basename($abs));
            }
        }
    }

    protected function exportCsv(array $items, string $filename)
    {
        $csv = "\xEF\xBB\xBF";
        $csv .= implode(';', [
            'No Sertifikat', 'Judul', 'Jenis', 'Pemilik', 'Fakultas', 'Prodi',
            'Tgl Terbit', 'Masa Berlaku', 'Status', 'Link Dokumen',
        ]) . "\n";

        foreach ($items as $row) {
            $csv .= implode(';', [
                $row['certificate_number'] ?? '',
                '"' . str_replace('"', '""', $row['title'] ?? '') . '"',
                inventori_type_label($row['type'] ?? ''),
                '"' . str_replace('"', '""', $row['owner_name'] ?? '') . '"',
                '"' . str_replace('"', '""', $row['faculty_nama'] ?? '') . '"',
                '"' . str_replace('"', '""', $row['prodi_nama'] ?? '') . '"',
                $row['issue_date'] ?? '',
                $row['expired_date'] ?? '',
                inventori_status_label($row['status'] ?? ''),
                $row['document_link'] ?? '',
            ]) . "\n";
        }

        return $this->response
            ->setHeader('Content-Type', 'text/csv; charset=UTF-8')
            ->setHeader('Content-Disposition', 'attachment; filename="' . $filename . '"')
            ->setBody($csv);
    }

    protected function exportPrint(array $items, bool $autoPrint = false)
    {
        return view('admin/inventori/print_bulk', [
            'title'      => 'Laporan Inventori HAKI UIG',
            'items'      => $items,
            'autoPrint'  => $autoPrint,
        ]);
    }

    /**
     * @param list<array<string, mixed>> $items
     */
    protected function exportPdfList(array $items, string $filename)
    {
        $pdf = (new InventoriPdfService())->renderListReport($items);

        return $this->exportPdfResponse($pdf, $filename);
    }

    protected function exportPdfResponse(string $pdfBinary, string $filename)
    {
        return $this->response
            ->setHeader('Content-Type', 'application/pdf')
            ->setHeader('Content-Disposition', 'attachment; filename="' . $filename . '"')
            ->setHeader('Content-Length', (string) strlen($pdfBinary))
            ->setBody($pdfBinary);
    }

    protected function validateUploads(bool $requireCertificate = false): ?RedirectResponse
    {
        $errors = [];

        $certErr = $this->upload->validateUploadedFile(
            $this->request->getFile('certificate_file'),
            'File sertifikat',
            InventoriUpload::MAX_CERT_KB,
            $requireCertificate,
        );
        if ($certErr !== null) {
            $errors['certificate_file'] = $certErr;
        }

        foreach ([
            ['application_letter_file', 'Surat pengajuan', InventoriUpload::MAX_DOC_KB],
            ['registration_proof_file', 'Bukti pendaftaran', InventoriUpload::MAX_DOC_KB],
        ] as [$field, $label, $maxKb]) {
            $err = $this->upload->validateUploadedFile(
                $this->request->getFile($field),
                $label,
                $maxKb,
                false,
            );
            if ($err !== null) {
                $errors[$field] = $err;
            }
        }

        $supporting = $this->request->getFileMultiple('supporting_files') ?? [];
        $uploadCount = 0;
        foreach ($supporting as $sf) {
            if ($sf->getError() === UPLOAD_ERR_NO_FILE) {
                continue;
            }
            $uploadCount++;
            $err = $this->upload->validateUploadedFile(
                $sf,
                'Dokumen pendukung #' . $uploadCount,
                InventoriUpload::MAX_SUPPORTING_KB,
                false,
            );
            if ($err !== null) {
                $errors['supporting_files'] = $err;
                break;
            }
        }

        if ($uploadCount > InventoriUpload::MAX_SUPPORTING_COUNT) {
            $errors['supporting_files'] = 'Maksimal ' . InventoriUpload::MAX_SUPPORTING_COUNT . ' file pendukung per unggahan.';
        }

        if ($errors === []) {
            return null;
        }

        return redirect()->back()->withInput()->with('errors', $errors);
    }

    protected function bulkArchive(array $ids)
    {
        foreach ($ids as $id) {
            $this->inventoryModel->update($id, ['status' => 'arsip']);
        }

        return redirect()->back()->with('success', count($ids) . ' data diarsipkan.');
    }
}
