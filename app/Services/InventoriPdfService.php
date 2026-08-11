<?php

namespace App\Services;

use Dompdf\Dompdf;
use Dompdf\Options;

class InventoriPdfService
{
    /**
     * @param list<array<string, mixed>> $items
     */
    public function renderListReport(array $items, string $title = 'Laporan Inventori HAKI UIG'): string
    {
        $html = view('admin/inventori/pdf_list', [
            'title' => $title,
            'items' => $items,
            'generatedAt' => date('d F Y H:i'),
        ]);

        return $this->render($html);
    }

    /**
     * @param array<string, mixed> $item
     */
    public function renderDetailReport(array $item): string
    {
        $html = view('admin/inventori/pdf_detail', [
            'item'        => $item,
            'generatedAt' => date('d F Y H:i'),
        ]);

        return $this->render($html);
    }

    protected function render(string $html): string
    {
        $options = new Options();
        $options->set('isRemoteEnabled', true);
        $options->set('defaultFont', 'DejaVu Sans');

        $dompdf = new Dompdf($options);
        $dompdf->loadHtml($html, 'UTF-8');
        $dompdf->setPaper('A4', 'portrait');
        $dompdf->render();

        return $dompdf->output();
    }
}
