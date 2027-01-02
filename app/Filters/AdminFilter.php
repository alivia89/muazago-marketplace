<?php

namespace App\Filters;

use CodeIgniter\Filters\FilterInterface;
use CodeIgniter\HTTP\RequestInterface;
use CodeIgniter\HTTP\ResponseInterface;

/**
 * 'admin'      untuk endpoint data, penolakan dibalas JSON.
 * 'admin:page' untuk halaman, penolakan tampil sebagai halaman biasa.
 */
class AdminFilter implements FilterInterface
{
    private bool $isPage = false;

    public function before(RequestInterface $request, $arguments = null)
    {
        $this->isPage = in_array('page', $arguments ?? [], true);
        $userId = (int) session()->get('user_id');

        if ($userId <= 0) {
            return $this->deny(
                'Unauthenticated. Please log in first.',
                401
            );
        }

        // Always verify the role from the database.
        $user = db_connect()
            ->table('users')
            ->select('id, role, account_status')
            ->where('id', $userId)
            ->get()
            ->getRowArray();

        if (!$user) {
            $this->endSession();

            return $this->deny(
                'User account not found.',
                401
            );
        }

        if (
            strtolower((string) $user['account_status']) !== 'active'
        ) {
            $this->endSession();

            return $this->deny(
                'Your account is inactive.',
                403
            );
        }

        if (strtolower((string) $user['role']) !== 'admin') {
            return $this->deny(
                'Access denied. Administrator privileges required.',
                403
            );
        }

        return null;
    }

    public function after(
        RequestInterface $request,
        ResponseInterface $response,
        $arguments = null
    ) {
    }

    /** Halaman dialihkan ke login dengan pesan, jadi sesinya dikosongkan saja, tidak dihancurkan. */
    private function endSession(): void
    {
        if ($this->isPage) {
            session()->remove(['user_id', 'username', 'email', 'full_name', 'role']);
            session()->regenerate(true);

            return;
        }

        session()->destroy();
    }

    private function deny(string $message, int $status)
    {
        if ($this->isPage) {
            if ((int) session()->get('user_id') <= 0) {
                return redirect()->to(site_url('admin/login'))->with('error', 'This account cannot sign in right now.');
            }

            return service('response')->setStatusCode($status)->setBody(view('admin/denied'));
        }

        return service('response')
            ->setStatusCode($status)
            ->setJSON([
                'success' => false,
                'message' => $message,
            ]);
    }
}
