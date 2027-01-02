<?php

namespace App\Controllers\Admin;

use App\Controllers\BaseController;

/** Login admin dengan email dan password (K4). Pembeli dan seller memakai magic link di LoginController. */
class AdminLoginController extends BaseController
{
    // Batas percobaan dalam 10 menit. Jatahnya kembali bertahap, bukan sekaligus.
    private const WINDOW = 600;
    private const PER_ACCOUNT = 5; // per email dari satu alamat IP
    private const PER_IP = 20;

    // Hash acak tanpa akun, supaya lama balasan untuk email yang tidak ada tetap sama
    private const DUMMY_HASH = '$2y$10$e.C6UeitZcYkhVP5/c0ZRO8D7Eabpw79KOXVrgcZO2/GXoZdNfTqy';

    public function index()
    {
        if ((int) session()->get('user_id') > 0) {
            return redirect()->to(site_url(session('role') === 'admin' ? 'admin' : '/'));
        }

        return view('admin/login', ['title' => 'Admin sign in - MuazaGo']);
    }

    public function login()
    {
        if ((int) session()->get('user_id') > 0) {
            return redirect()->to(site_url(session('role') === 'admin' ? 'admin' : '/'));
        }

        $email = $this->request->getPost('email');
        $email = is_string($email) ? strtolower(trim($email)) : '';
        $password = $this->request->getPost('password');
        $password = is_string($password) ? $password : '';

        if (! filter_var($email, FILTER_VALIDATE_EMAIL) || strlen($email) > 255 || $password === '') {
            return $this->fail($email, 'Please enter your email address and password.');
        }

        $throttler = service('throttler');
        $ip = $this->request->getIPAddress();
        $accountKey = 'admin-login-' . sha1($ip . '|' . $email);

        if (! $throttler->check('admin-login-' . sha1($ip), self::PER_IP, self::WINDOW)
            || ! $throttler->check($accountKey, self::PER_ACCOUNT, self::WINDOW)) {
            return $this->fail($email, 'Too many attempts. Please try again in a few minutes.');
        }

        $user = db_connect()->table('users')
            ->where('email', $email)
            ->where('role', 'admin')
            ->get()->getRowArray();

        $valid = password_verify($password, $user['password'] ?? self::DUMMY_HASH);

        // Satu pesan untuk semua sebab, supaya tidak ketahuan email mana yang milik admin
        if (! $user || ! $valid || strtolower((string) $user['account_status']) !== 'active') {
            return $this->fail($email, 'Incorrect email or password.');
        }

        $throttler->remove($accountKey);

        session()->regenerate(true);
        session()->set([
            'user_id'   => (int) $user['id'],
            'username'  => $user['username'],
            'email'     => $user['email'],
            'full_name' => (string) ($user['full_name'] ?? ''),
            'role'      => $user['role'],
        ]);

        return redirect()->to(site_url('admin'));
    }

    /** Hanya email yang diisi ulang. Password tidak pernah disimpan di sesi. */
    private function fail(string $email, string $message)
    {
        return redirect()->to(site_url('admin/login'))->with('admin_email', $email)->with('error', $message);
    }
}
