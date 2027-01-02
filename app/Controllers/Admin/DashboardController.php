<?php

namespace App\Controllers\Admin;

use App\Controllers\BaseController;

class DashboardController extends BaseController
{
    /** GET /admin. Angka lainnya ditambahkan di 6.7. */
    public function index()
    {
        return view('admin/dashboard', [
            'title'   => 'Dashboard',
            'pending' => db_connect()->table('stores')->where('approval_status', 'Pending')->countAllResults(),
        ]);
    }
}
