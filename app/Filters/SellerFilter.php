<?php

namespace App\Filters;

use CodeIgniter\Filters\FilterInterface;
use CodeIgniter\HTTP\RequestInterface;
use CodeIgniter\HTTP\ResponseInterface;

/**
 * 'seller'      untuk endpoint data, penolakan dibalas JSON.
 * 'seller:page' untuk halaman, penolakan tampil sebagai halaman biasa.
 */
class SellerFilter implements FilterInterface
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

        if (strtolower((string) $user['role']) !== 'seller') {
            return $this->deny(
                'Access denied. Seller privileges required.',
                403
            );
        }

        $store = db_connect()
            ->table('stores')
            ->select('id, approval_status, is_active')
            ->where('user_id', $userId)
            ->get()
            ->getRowArray();

        if (!$store) {
            return $this->deny(
                'Seller store application not found.',
                403
            );
        }

        if (
            strtolower((string) $store['approval_status']) !== 'approved'
        ) {
            return $this->deny(
                'Your store has not been approved by Admin.',
                403
            );
        }

        if ((int) $store['is_active'] !== 1) {
            return $this->deny(
                'Your store has been deactivated by Admin.',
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
            return $this->denyPage($status);
        }

        return service('response')
            ->setStatusCode($status)
            ->setJSON([
                'success' => false,
                'message' => $message,
            ]);
    }

    private function denyPage(int $status)
    {
        $userId = (int) session()->get('user_id');

        if ($userId <= 0) {
            return redirect()->to(site_url('login'))->with('error', 'This account cannot sign in right now.');
        }

        $store = db_connect()->table('stores')
            ->select('approval_status, is_active, rejection_reason')
            ->where('user_id', $userId)
            ->get()->getRowArray();

        return service('response')
            ->setStatusCode($status)
            ->setBody(view('seller/denied', ['store' => $store]));
    }
}
