<?php

namespace App\Controllers;

class PublicController extends BaseController
{
    public function landing(): string
    {
        return view('public/landing', [
            'title' => 'Sentra HAKI Universitas Ichsan Gorontalo',
            'data'  => $this->dummyData(),
        ]);
    }

    public function dashboard(): string
    {
        return view('public/dashboard_public', [
            'title' => 'Dashboard Publik HAKI UIG',
            'data'  => $this->dummyData(),
        ]);
    }

    public function about(): string
    {
        return view('public/about', [
            'title' => 'Tentang Sentra HAKI UIG',
            'data'  => $this->dummyData(),
        ]);
    }

    /**
     * Data dummy sementara untuk dashboard publik.
     *
     * @return array<string, mixed>
     */
    private function dummyData(): array
    {
        return [
            'kpis' => [
                'total_haki'     => 428,
                'approved_haki'  => 301,
                'active_faculty' => 8,
                'innovation_team'=> 64,
            ],
            'growth_chart' => [
                'labels' => ['Jan', 'Feb', 'Mar', 'Apr', 'May', 'Jun', 'Jul', 'Aug'],
                'values' => [12, 19, 17, 24, 31, 29, 38, 45],
            ],
            'status_chart' => [
                'labels' => ['Disetujui', 'Review', 'Revisi', 'Draft'],
                'values' => [301, 57, 43, 27],
            ],
            'faculty_ranking' => [
                ['name' => 'Fakultas Teknologi Informasi', 'count' => 138],
                ['name' => 'Fakultas Ekonomi', 'count' => 92],
                ['name' => 'FKIP', 'count' => 74],
                ['name' => 'Fakultas Hukum', 'count' => 51],
                ['name' => 'Fakultas Pertanian', 'count' => 39],
            ],
            'top_types' => [
                ['name' => 'Hak Cipta', 'count' => 214, 'percent' => 50],
                ['name' => 'Paten Sederhana', 'count' => 96, 'percent' => 22],
                ['name' => 'Desain Industri', 'count' => 61, 'percent' => 14],
                ['name' => 'Merek Dagang', 'count' => 39, 'percent' => 9],
                ['name' => 'Rahasia Dagang', 'count' => 18, 'percent' => 5],
            ],
            'target_progress' => [
                'target_year' => 500,
                'current'     => 428,
                'percent'     => 86,
            ],
            'recent_haki' => [
                ['title' => 'Sistem Monitoring Kualitas Air Berbasis IoT', 'faculty' => 'FTI', 'type' => 'Paten', 'date' => '2026-05-10'],
                ['title' => 'Modul Pembelajaran Interaktif Matematika', 'faculty' => 'FKIP', 'type' => 'Hak Cipta', 'date' => '2026-05-06'],
                ['title' => 'Aplikasi Marketplace Produk Lokal Gorontalo', 'faculty' => 'FE', 'type' => 'Hak Cipta', 'date' => '2026-05-02'],
                ['title' => 'Brand Kopi Nusantara UIG', 'faculty' => 'FE', 'type' => 'Merek Dagang', 'date' => '2026-04-28'],
            ],
            'showcase' => [
                [
                    'title' => 'Drone Pemetaan Lahan Cerdas',
                    'desc'  => 'Inovasi lintas prodi untuk pemetaan lahan pertanian presisi di Gorontalo.',
                    'badge' => 'Unggulan 2026',
                ],
                [
                    'title' => 'Platform Arsip Digital Kearifan Lokal',
                    'desc'  => 'Sistem preservasi budaya lokal berbasis web semantik dan AI indexing.',
                    'badge' => 'Kolaborasi Nasional',
                ],
                [
                    'title' => 'Mesin Pengering Hasil Panen Hemat Energi',
                    'desc'  => 'Teknologi tepat guna untuk meningkatkan kualitas hasil pascapanen petani.',
                    'badge' => 'Siap Hilirisasi',
                ],
            ],
            'about' => [
                'vision' => 'Menjadi pusat layanan dan inkubasi kekayaan intelektual unggulan di kawasan timur Indonesia.',
                'mission' => [
                    'Meningkatkan literasi HKI bagi sivitas akademika.',
                    'Mempercepat proses pendampingan pendaftaran HAKI.',
                    'Mendorong hilirisasi inovasi kampus ke dunia industri.',
                    'Membangun ekosistem riset, bisnis, dan perlindungan legal yang berkelanjutan.',
                ],
            ],
        ];
    }
}
