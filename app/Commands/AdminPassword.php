<?php

namespace App\Commands;

use CodeIgniter\CLI\BaseCommand;
use CodeIgniter\CLI\CLI;

/** Mengisi password admin lewat terminal, supaya password tidak pernah ditulis di kode, dokumen, atau chat. */
class AdminPassword extends BaseCommand
{
    private const MIN_LENGTH = 12;
    private const MAX_BYTES = 72; // bcrypt mengabaikan sisanya

    protected $group       = 'MuazaGo';
    protected $name        = 'admin:password';
    protected $description = 'Mengganti password akun admin.';
    protected $usage       = 'admin:password <email>';
    protected $arguments   = ['email' => 'Email akun yang sudah ber-role admin.'];

    public function run(array $params)
    {
        $email = strtolower(trim((string) ($params[0] ?? CLI::prompt('Email admin'))));
        $db = db_connect();
        $admin = $db->table('users')->where('email', $email)->where('role', 'admin')->get()->getRowArray();

        if (! $admin) {
            CLI::error('Tidak ada akun admin dengan email itu.');

            return EXIT_ERROR;
        }

        CLI::write('Password terlihat saat diketik. Layar dibersihkan setelah selesai.', 'yellow');
        $password = CLI::prompt('Password baru (minimal ' . self::MIN_LENGTH . ' huruf)');
        $repeat = CLI::prompt('Ulangi password baru');
        CLI::clearScreen();

        if (mb_strlen($password) < self::MIN_LENGTH || strlen($password) > self::MAX_BYTES) {
            CLI::error('Password harus ' . self::MIN_LENGTH . ' sampai ' . self::MAX_BYTES . ' huruf. Password lama tidak berubah.');

            return EXIT_ERROR;
        }

        if ($password !== $repeat) {
            CLI::error('Kedua password tidak sama. Password lama tidak berubah.');

            return EXIT_ERROR;
        }

        $db->table('users')->where('id', $admin['id'])->where('role', 'admin')->update([
            'password'   => password_hash($password, PASSWORD_DEFAULT),
            'updated_at' => date('Y-m-d H:i:s'),
        ]);

        CLI::write('Password admin sudah diganti. Masuk lewat ' . site_url('admin/login'), 'green');

        return EXIT_SUCCESS;
    }
}
