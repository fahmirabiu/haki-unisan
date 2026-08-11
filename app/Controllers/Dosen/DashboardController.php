<?php

namespace App\Controllers\Dosen;

use App\Controllers\BaseController;

class DashboardController extends BaseController
{
    public function index()
    {
        return view('dosen/dashboard', [
            'title' => 'Dashboard Dosen - HAKI UIG',
        ]);
    }
}
