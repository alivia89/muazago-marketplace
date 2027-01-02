<?php

namespace App\Controllers\Admin;

use App\Controllers\ProfileController;
use App\Models\UserModel;

/** My Profile admin. Penyimpanan dan aturannya sama dengan profil marketplace (ProfileController::update()). */
class AdminProfileController extends ProfileController
{
    protected string $page = 'admin/profile';

    public function index()
    {
        // Akunnya pasti ada, karena AdminFilter baru saja membacanya dari database
        return view('admin/profile', [
            'title' => 'My Profile',
            'user'  => (new UserModel())->find($this->userId()),
        ]);
    }
}
