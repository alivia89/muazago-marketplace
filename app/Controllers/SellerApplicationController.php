<?php

namespace App\Controllers;

use Throwable;

class SellerApplicationController extends BaseController
{
    /**
     * Check current seller application status.
     *
     * GET /seller/application/status
     */
    public function status()
    {
        $userId = (int) session()->get('user_id');

        $store = db_connect()
            ->table('stores')
            ->where('user_id', $userId)
            ->get()
            ->getRowArray();

        if (!$store) {
            return $this->response
                ->setStatusCode(200)
                ->setJSON([
                    'success' => true,
                    'has_application' => false,
                    'status' => 'Not Applied',
                    'message' => 'You have not submitted a store application.',
                ]);
        }

        return $this->response
            ->setStatusCode(200)
            ->setJSON([
                'success' => true,
                'has_application' => true,
                'store' => [
                    'id' => (int) $store['id'],
                    'store_name' => $store['store_name'],
                    'store_username' => $store['store_username'],
                    'approval_status' => $store['approval_status'],
                    'approved_at' => $store['approved_at'],
                    'rejection_reason' => $store['rejection_reason'],
                    'created_at' => $store['created_at'],
                ],
            ]);
    }

    /**
     * Submit or resubmit seller application.
     *
     * POST /seller/application
     */
    public function apply()
    {
        $userId = (int) session()->get('user_id');

        // Accept JSON or regular form data.
        $payload = $this->request->getJSON(true);

        if (!is_array($payload)) {
            $payload = $this->request->getPost();
        }

        $storeName = trim(
            (string) ($payload['store_name'] ?? '')
        );

        $storeUsername = strtolower(trim(
            (string) ($payload['store_username'] ?? '')
        ));

        // Validate store name.
        if (
            $storeName === ''
            || mb_strlen($storeName) < 2
            || mb_strlen($storeName) > 100
        ) {
            return $this->fail(
                'Store name must contain 2-100 characters.',
                422
            );
        }

        // Validate store username.
        if (
            !preg_match(
                '/^[a-z0-9](?:[a-z0-9-]{0,98}[a-z0-9])?$/',
                $storeUsername
            )
            || strlen($storeUsername) > 100
        ) {
            return $this->fail(
                'Store username must use lowercase letters, numbers, and hyphens. It cannot start or end with a hyphen.',
                422
            );
        }

        $db = db_connect();

        // Verify account directly from database.
        $user = $db->table('users')
            ->where('id', $userId)
            ->get()
            ->getRowArray();

        if (!$user) {
            session()->destroy();

            return $this->fail(
                'User account not found.',
                401
            );
        }

        if (
            strtolower((string) $user['account_status']) !== 'active'
        ) {
            return $this->fail(
                'Your account is not active.',
                403
            );
        }

        if (strtolower((string) $user['role']) === 'admin') {
            return $this->fail(
                'Administrator accounts cannot apply as sellers.',
                403
            );
        }

        // Check existing store application.
        $existingStore = $db->table('stores')
            ->where('user_id', $userId)
            ->get()
            ->getRowArray();

        if ($existingStore) {
            $existingStatus = strtolower(
                (string) $existingStore['approval_status']
            );

            if ($existingStatus === 'approved') {
                return $this->fail(
                    'Your store has already been approved.',
                    409
                );
            }

            if ($existingStatus === 'pending') {
                return $this->fail(
                    'Your store application is still pending.',
                    409
                );
            }
        }

        // Check username availability.
        $usernameQuery = $db->table('stores')
            ->where('store_username', $storeUsername);

        if ($existingStore) {
            $usernameQuery->where(
                'id !=',
                (int) $existingStore['id']
            );
        }

        if ($usernameQuery->countAllResults() > 0) {
            return $this->fail(
                'Store username is already taken.',
                409
            );
        }

        $now = date('Y-m-d H:i:s');

        $db->transBegin();

        try {
            $storeData = [
                'store_name' => $storeName,
                'store_username' => $storeUsername,
                'approval_status' => 'Pending',
                'approved_by' => null,
                'approved_at' => null,
                'rejection_reason' => null,
                'updated_at' => $now,
            ];

            if ($existingStore) {
                // Resubmit rejected application.
                $db->table('stores')
                    ->where('id', (int) $existingStore['id'])
                    ->update($storeData);

                $storeId = (int) $existingStore['id'];
            } else {
                // First seller application.
                $storeData['user_id'] = $userId;
                $storeData['created_at'] = $now;

                $db->table('stores')->insert($storeData);

                $storeId = (int) $db->insertID();
            }

            // Change user role to seller.
            $db->table('users')
                ->where('id', $userId)
                ->update([
                    'role' => 'seller',
                    'updated_at' => $now,
                ]);

            if (!$db->transStatus()) {
                throw new \RuntimeException(
                    'Database transaction failed.'
                );
            }

            $db->transCommit();

            // Update current session.
            session()->set('role', 'seller');

            return $this->response
                ->setStatusCode($existingStore ? 200 : 201)
                ->setJSON([
                    'success' => true,
                    'message' => 'Your store application has been submitted successfully.',
                    'data' => [
                        'store_id' => $storeId,
                        'store_name' => $storeName,
                        'store_username' => $storeUsername,
                        'approval_status' => 'Pending',
                    ],
                ]);
        } catch (Throwable $e) {
            $db->transRollback();

            log_message(
                'error',
                'Seller application error: {message}',
                ['message' => $e->getMessage()]
            );

            return $this->fail(
                'Unable to submit seller application. Please try again.',
                500
            );
        }
    }

    /**
     * Standard JSON error response.
     */
    private function fail(string $message, int $status)
    {
        return $this->response
            ->setStatusCode($status)
            ->setJSON([
                'success' => false,
                'message' => $message,
            ]);
    }
}
