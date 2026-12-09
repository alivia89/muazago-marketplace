<?php

namespace App\Models;

use CodeIgniter\Model;

class UserModel extends Model
{
    protected $table = 'users';
    protected $primaryKey = 'id';
    protected $useTimestamps = true;

    // Hanya field profil yang boleh diubah lewat halaman Profile.
    // role / account_status / password sengaja TIDAK ada di sini.
    protected $allowedFields = ['username', 'full_name'];
}
