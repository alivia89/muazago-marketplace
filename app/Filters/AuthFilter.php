<?php

namespace App\Filters;

use CodeIgniter\Filters\FilterInterface;
use CodeIgniter\HTTP\RequestInterface;
use CodeIgniter\HTTP\ResponseInterface;

class AuthFilter implements FilterInterface
{
    public function before(RequestInterface $request, $arguments = null)
    {
        if ((int) session()->get('user_id') > 0) {
            return;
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

    public function after(RequestInterface $request, ResponseInterface $response, $arguments = null)
    {
    }
}