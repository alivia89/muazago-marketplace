<?php

namespace App\Controllers\Admin;

use App\Controllers\BaseController;
use App\Models\AdminStoreModel;

class DashboardController extends BaseController
{
    /** GET /admin */
    public function index()
    {
        return view('admin/dashboard', [
            'title'  => 'Dashboard',
            'totals' => (new AdminStoreModel())->totals(),
        ]);
    }
}
