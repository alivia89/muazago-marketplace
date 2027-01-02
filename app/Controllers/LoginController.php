<?php

namespace App\Controllers;

class LoginController extends BaseController
{
    private const TOKEN_TTL_MINUTES = 15;
    private const MAX_REQUESTS_PER_10_MIN = 5;
    private const NEW_USER_STATUS = 'active';          // sesuaikan dengan nilai di kolom account_status
    private const BLOCKED_STATUSES = ['suspended', 'banned', 'blocked', 'inactive'];

    public function index()
    {
        $redirect = $this->safeRedirect($this->request->getGet('redirect'));

        if ((int) session()->get('user_id') > 0) {
            return redirect()->to(site_url(ltrim($redirect, '/')));
        }

        return view('Auth/login', [
            'title'    => 'Sign in - MuazaGo',
            'redirect' => $redirect,
        ]);
    }

    public function send()
    {
        $email = strtolower(trim((string) $this->request->getPost('email')));
        $redirect = $this->safeRedirect($this->request->getPost('redirect'));
        $back = site_url('login') . '?redirect=' . rawurlencode($redirect);

        if (! filter_var($email, FILTER_VALIDATE_EMAIL) || strlen($email) > 255) {
            return redirect()->to($back)->withInput()->with('error', 'Please enter a valid email address.');
        }

        $db = db_connect();
        $now = date('Y-m-d H:i:s');

        $recent = $db->table('login_tokens')
            ->where('email', $email)
            ->where('created_at >=', date('Y-m-d H:i:s', time() - 600))
            ->countAllResults();

        if ($recent >= self::MAX_REQUESTS_PER_10_MIN) {
            return redirect()->to($back)->withInput()->with('error', 'Too many requests. Please try again in a few minutes.');
        }

        $token = bin2hex(random_bytes(32));

        $db->table('login_tokens')->insert([
            'email'      => $email,
            'token_hash' => hash('sha256', $token),
            'redirect'   => $redirect,
            'expires_at' => date('Y-m-d H:i:s', time() + self::TOKEN_TTL_MINUTES * 60),
            'created_at' => $now,
        ]);

        // Admin memakai admin/login (K4). Link tidak dikirim, tetapi token tetap dicatat dan
        // balasannya sama, supaya orang lain tidak tahu bahwa email ini milik admin.
        $isAdmin = $db->table('users')->where('email', $email)->where('role', 'admin')->countAllResults() > 0;

        $link = site_url('login/verify') . '?token=' . $token;

        if (! $isAdmin) {
            $this->deliver($email, $link);
        }

        $response = redirect()->to($back)->with('sent_email', $email);

        if (ENVIRONMENT === 'development' && ! $isAdmin) {
            $response = $response->with('dev_link', $link);
        }

        return $response;
    }

    public function verify()
    {
        $token = (string) $this->request->getGet('token');
        // Dibungkus fungsi: with() langsung menyimpan pesan ke sesi, jadi hanya boleh jalan saat login gagal.
        $fail = static fn () => redirect()->to(site_url('login'))->with('error', 'This sign-in link is invalid or has expired. Please request a new one.');

        if (! preg_match('/^[a-f0-9]{64}$/', $token)) {
            return $fail();
        }

        $db = db_connect();
        $now = date('Y-m-d H:i:s');

        $row = $db->table('login_tokens')
            ->where('token_hash', hash('sha256', $token))
            ->where('used_at IS NULL', null, false)
            ->where('expires_at >=', $now)
            ->get()->getRowArray();

        if (! $row) {
            return $fail();
        }

        // Tandai terpakai secara atomik (link hanya bisa dipakai sekali)
        $db->table('login_tokens')->where('id', $row['id'])->where('used_at IS NULL', null, false)->update(['used_at' => $now]);

        if ($db->affectedRows() !== 1) {
            return $fail();
        }

        $user = $db->table('users')->where('email', $row['email'])->get()->getRowArray();

        if (! $user) {
            $db->table('users')->insert([
                'username'       => $this->makeUsername($row['email']),
                'email'          => $row['email'],
                'password'       => password_hash(bin2hex(random_bytes(16)), PASSWORD_DEFAULT), // tidak untuk login
                'role'           => 'buyer',
                'account_status' => self::NEW_USER_STATUS,
                'created_at'     => $now,
                'updated_at'     => $now,
            ]);
            $user = $db->table('users')->where('id', $db->insertID())->get()->getRowArray();
        }

        // Dicek lagi di sini: akun bisa menjadi admin setelah link dikirim
        if ($user['role'] === 'admin') {
            return $fail();
        }

        if (in_array(strtolower((string) $user['account_status']), self::BLOCKED_STATUSES, true)) {
            return redirect()->to(site_url('login'))->with('error', 'This account cannot sign in right now.');
        }

        session()->regenerate();
        session()->set([
            'user_id'  => (int) $user['id'],
            'username' => $user['username'],
            'email'    => $user['email'],
            'full_name' => (string) ($user['full_name'] ?? ''),
            'role'     => $user['role'],
        ]);

        return redirect()->to(site_url(ltrim($this->safeRedirect($row['redirect']), '/')));
    }

    public function logout()
    {
        session()->destroy();

        return redirect()->to(site_url('/'));
    }

    /** Hanya path internal yang diizinkan (cegah open redirect). */
    private function safeRedirect($path): string
    {
        $path = trim((string) $path);

        if ($path === '' || $path[0] !== '/' || str_starts_with($path, '//') || str_contains($path, '\\') || preg_match('/[\r\n]/', $path)) {
            return '/';
        }

        return $path;
    }

    private function makeUsername(string $email): string
    {
        $base = substr(preg_replace('/[^a-z0-9]/', '', strtolower((string) strstr($email, '@', true))), 0, 30) ?: 'user';
        $name = $base;
        $db = db_connect();

        while ($db->table('users')->where('username', $name)->countAllResults() > 0) {
            $name = $base . random_int(100, 9999);
        }

        return $name;
    }

    private function deliver(string $email, string $link): bool
    {
        // Development: cukup catat ke writable/logs (dan tampil di layar).
        if (ENVIRONMENT === 'development') {
            log_message('info', "[MAGIC LINK] {$email} => {$link}");

            return true;
        }

        // Produksi: butuh pengaturan SMTP (Config/Email.php atau .env).
        $mail = service('email');
        $mail->setTo($email);
        $mail->setSubject('Your MuazaGo sign-in link');
        $mail->setMessage(
            '<p>Click the button below to sign in to MuazaGo. This link expires in '
            . self::TOKEN_TTL_MINUTES . ' minutes and can be used once.</p>'
            . '<p><a href="' . esc($link, 'attr') . '">Sign in to MuazaGo</a></p>'
            . '<p>If you did not request this, you can ignore this email.</p>'
        );

        return (bool) $mail->send(false);
    }
}