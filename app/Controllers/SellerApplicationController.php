<?php

namespace App\Controllers;

use App\Models\AddressModel;
use Throwable;

class SellerApplicationController extends BaseController
{
    private const MAX_DESCRIPTION = 500;

    /** Halaman form atau status pengajuan. GET /seller/apply */
    public function form()
    {
        $userId = (int) session()->get('user_id');
        $db = db_connect();

        $store = $db->table('stores')->where('user_id', $userId)->get()->getRowArray();

        if (strtolower((string) ($store['approval_status'] ?? '')) === 'approved') {
            return redirect()->to(site_url('seller/listings'));
        }

        // Role dibaca dari database karena yang di sesi bisa sudah lama
        $user = $db->table('users')->select('role')->where('id', $userId)->get()->getRowArray();

        return view('seller/apply', [
            'title'     => 'Sell on MuazaGo',
            'store'     => $store,
            'isAdmin'   => strtolower((string) ($user['role'] ?? '')) === 'admin',
            'countries' => AddressModel::COUNTRIES,
        ]);
    }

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
     * Isi: store_name, store_username, country (kode, contoh ID), description (opsional).
     * Role akun tidak diubah di sini, baru jadi seller saat disetujui admin.
     */
    public function apply()
    {
        $userId = (int) session()->get('user_id');

        // Accept JSON or regular form data.
        // getJSON() melempar error untuk isi yang bukan JSON, jadi jenisnya dicek dulu.
        try {
            $payload = $this->request->is('json')
                ? $this->request->getJSON(true)
                : $this->request->getPost();
        } catch (Throwable) {
            $payload = null;
        }

        if (!is_array($payload)) {
            return $this->fail('Invalid request data.', 422);
        }

        $storeName = $this->text($payload, 'store_name');
        $storeUsername = strtolower($this->text($payload, 'store_username'));
        $country = $this->text($payload, 'country');
        $description = str_replace("\r\n", "\n", $this->text($payload, 'description'));

        // Validate store name.
        if (
            $storeName === ''
            || mb_strlen($storeName) < 2
            || mb_strlen($storeName) > 100
        ) {
            return $this->fail(
                'Store name must contain 2-100 characters.',
                422,
                'store_name'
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
                422,
                'store_username'
            );
        }

        // Dicek di sini karena MySQL memotong teks yang kepanjangan tanpa error.
        if (!isset(AddressModel::COUNTRIES[$country])) {
            return $this->fail(
                'Please select a country from the list.',
                422,
                'country'
            );
        }

        if (mb_strlen($description) > self::MAX_DESCRIPTION) {
            return $this->fail(
                'Shop description cannot exceed ' . self::MAX_DESCRIPTION . ' characters.',
                422,
                'description'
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
                409,
                'store_username'
            );
        }

        $now = date('Y-m-d H:i:s');

        $db->transBegin();

        try {
            $storeData = [
                'store_name' => $storeName,
                'store_username' => $storeUsername,
                'country' => AddressModel::COUNTRIES[$country][0],
                'description' => $description !== '' ? $description : null,
                'approval_status' => 'Pending',
                'approved_by' => null,
                'approved_at' => null,
                'rejection_reason' => null,
                'updated_at' => $now,
            ];

            if ($existingStore) {
                // Resubmit rejected application. Syarat status mencegah kiriman
                // yang terlambat menimpa pengajuan yang sudah Pending atau Approved.
                $storeId = (int) $existingStore['id'];

                $saved = $db->table('stores')
                    ->where('id', $storeId)
                    ->where('approval_status', 'Rejected')
                    ->update($storeData);

                if ($saved && $db->affectedRows() !== 1) {
                    $db->transRollback();

                    return $this->fail(
                        'Your store application has already been submitted.',
                        409
                    );
                }
            } else {
                // First seller application.
                $storeData['user_id'] = $userId;
                $storeData['created_at'] = $now;

                $saved = $db->table('stores')->insert($storeData);
                $storeId = (int) $db->insertID();
            }

            // 1062: akun atau URL toko yang sama baru saja disimpan kiriman lain.
            if (!$saved && (int) $db->error()['code'] === 1062) {
                $db->transRollback();

                $hasStore = !$existingStore && $db->table('stores')
                    ->where('user_id', $userId)
                    ->countAllResults() > 0;

                return $this->fail(
                    $hasStore
                        ? 'Your store application is still pending.'
                        : 'Store username is already taken.',
                    409,
                    $hasStore ? null : 'store_username'
                );
            }

            if (!$db->transStatus()) {
                throw new \RuntimeException(
                    'Database transaction failed.'
                );
            }

            $db->transCommit();

            return $this->response
                ->setStatusCode($existingStore ? 200 : 201)
                ->setJSON([
                    'success' => true,
                    'message' => 'Your store application has been submitted successfully.',
                    'data' => [
                        'store_id' => $storeId,
                        'store_name' => $storeName,
                        'store_username' => $storeUsername,
                        'country' => $storeData['country'],
                        'description' => $storeData['description'],
                        'approval_status' => 'Pending',
                    ],
                    'csrfHash' => csrf_hash(),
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

    /** Isian teks. Yang bukan teks atau rusak dianggap kosong. */
    private function text(array $payload, string $key): string
    {
        $value = $payload[$key] ?? '';

        return is_string($value) && mb_check_encoding($value, 'UTF-8') ? trim($value) : '';
    }

    /**
     * Standard JSON error response.
     * Token ikut dikirim karena berganti setiap POST, termasuk saat ditolak.
     * $field: isian yang salah, supaya pesannya tampil di isian itu.
     */
    private function fail(string $message, int $status, ?string $field = null)
    {
        return $this->response
            ->setStatusCode($status)
            ->setJSON([
                'success' => false,
                'message' => $message,
                'data' => ['field' => $field],
                'csrfHash' => csrf_hash(),
            ]);
    }
}
