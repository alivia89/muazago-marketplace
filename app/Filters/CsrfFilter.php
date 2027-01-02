<?php

namespace App\Filters;

use CodeIgniter\Filters\CSRF;
use CodeIgniter\HTTP\IncomingRequest;
use CodeIgniter\HTTP\RequestInterface;
use CodeIgniter\Security\Exceptions\SecurityException;

/**
 * Pengecekan token tetap milik CI4. Yang berbeda hanya balasannya: form biasa dikembalikan
 * ke halaman asalnya dengan pesan, sedangkan permintaan JavaScript tetap dibalas 403.
 */
class CsrfFilter extends CSRF
{
    public function before(RequestInterface $request, $arguments = null)
    {
        if (! $request instanceof IncomingRequest) {
            return null;
        }

        try {
            service('security')->verify($request);
        } catch (SecurityException $e) {
            // Hanya form yang dikirim browser yang meminta HTML. fetch() bawaan mengirim Accept: */*
            if ($request->isAJAX() || ! str_contains($request->getHeaderLine('Accept'), 'text/html')) {
                throw $e;
            }

            // Bukan redirect()->back(): itu memakai halaman terakhir di sesi, yang bisa milik tab lain.
            $referer = $request->getHeaderLine('Referer');
            $target = str_starts_with($referer, base_url('/')) ? $referer : site_url('/');

            $response = redirect()->to($target);

            // withInput() menyimpan seluruh isian di sesi, jadi form berpassword tidak memakainya
            if ($request->getPost('password') === null) {
                $response->withInput();
            }

            return $response->with('error', 'This page was out of date, so your last action was not saved. Please try again.');
        }

        return null;
    }
}
