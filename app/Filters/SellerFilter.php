<?php

namespace App\Filters;

use CodeIgniter\Filters\FilterInterface;
use CodeIgniter\HTTP\RequestInterface;
use CodeIgniter\HTTP\ResponseInterface;

class SellerFilter implements FilterInterface
{
    public function before(RequestInterface $request, $arguments = null)
    {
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
            session()->destroy();

            return $this->deny(
                'User account not found.',
                401
            );
        }

        if (
            strtolower((string) $user['account_status']) !== 'active'
        ) {
            session()->destroy();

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
            ->select('id, approval_status')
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

        return null;
    }

    public function after(
        RequestInterface $request,
        ResponseInterface $response,
        $arguments = null
    ) {
    }

    private function deny(string $message, int $status)
    {
        return service('response')
            ->setStatusCode($status)
            ->setJSON([
                'success' => false,
                'message' => $message,
            ]);
    }
}
