<?php

namespace App\Filters;

use CodeIgniter\Filters\FilterInterface;
use CodeIgniter\HTTP\RequestInterface;
use CodeIgniter\HTTP\ResponseInterface;

class AuthFilter implements FilterInterface
{
    public function before(RequestInterface $request, $arguments = null)
    {
        $userId = (int) session()->get('user_id');

        if ($userId > 0) {
            if ($this->isActive($userId)) {
                return;
            }

            // Akun diblokir atau dihapus saat sesinya masih terbuka: keluarkan, pesannya tampil di halaman login
            session()->remove(['user_id', 'username', 'email', 'full_name', 'role', 'buy_now', 'checkout_items']);
            session()->regenerate(true);
            session()->setFlashdata('error', 'This account cannot sign in right now.');
        }

        // Halaman asal untuk kembali setelah login (POST non-AJAX: kembali ke beranda).
        $target = '/';

        if (strtolower($request->getMethod()) === 'get') {
            $query = $request->getUri()->getQuery();
            $target = '/' . ltrim(uri_string(), '/') . ($query !== '' ? '?' . $query : '');
        }

        $loginUrl = str_starts_with(trim(uri_string(), '/') . '/', 'admin/')
            ? site_url('admin/login')
            : site_url('login') . '?redirect=' . rawurlencode($target);

        if ($request->isAJAX()) {
            return service('response')->setStatusCode(401)->setJSON([
                'success'  => false,
                'message'  => 'Please log in first.',
                'loginUrl' => $loginUrl,
                'csrfHash' => csrf_hash(),
            ]);
        }

        return redirect()->to($loginUrl);
    }

    private function isActive(int $userId): bool
    {
        $user = db_connect()->table('users')->select('account_status')->where('id', $userId)->get()->getRowArray();

        return $user !== null && strtolower((string) $user['account_status']) === 'active';
    }

    public function after(RequestInterface $request, ResponseInterface $response, $arguments = null)
    {
    }
}