<?php

namespace App\Controllers\Admin;

use App\Controllers\BaseController;
use Throwable;

class SellerApprovalController extends BaseController
{
    /**
     * GET /admin/sellers/pending
     *
     * Display seller applications awaiting review.
     */
    public function index()
    {
        $db = db_connect();

        $sellers = $db->table('stores s')
            ->select([
                's.id AS store_id',
                's.user_id',
                's.store_name',
                's.store_username',
                's.country',
                's.description',
                's.approval_status',
                's.created_at',
                'u.username',
                'u.full_name',
                'u.email',
                'u.account_status',
            ])
            ->join('users u', 'u.id = s.user_id')
            ->where('s.approval_status', 'Pending')
            ->orderBy('s.created_at', 'ASC')
            ->get()
            ->getResultArray();

        return $this->response->setJSON([
            'success' => true,
            'total' => count($sellers),
            'data' => $sellers,
        ]);
    }

    /**
     * GET /admin/sellers/(:num)
     *
     * Display one seller application.
     */
    public function show(int $storeId)
    {
        if ($storeId <= 0) {
            return $this->fail('Invalid store ID.', 400);
        }

        $store = db_connect()->table('stores s')
            ->select([
                's.id AS store_id',
                's.user_id',
                's.store_name',
                's.store_username',
                's.country',
                's.description',
                's.approval_status',
                's.approved_by',
                's.approved_at',
                's.rejection_reason',
                's.created_at',
                's.updated_at',
                'u.username',
                'u.full_name',
                'u.email',
                'u.role',
                'u.account_status',
            ])
            ->join('users u', 'u.id = s.user_id')
            ->where('s.id', $storeId)
            ->get()
            ->getRowArray();

        if (!$store) {
            return $this->fail('Seller application not found.', 404);
        }

        return $this->response->setJSON([
            'success' => true,
            'data' => $store,
        ]);
    }

    /**
     * POST /admin/sellers/(:num)/approve
     */
    public function approve(int $storeId)
    {
        return $this->decide($storeId, 'Approved', null);
    }

    /**
     * POST /admin/sellers/(:num)/reject
     */
    public function reject(int $storeId)
    {
        // getJSON() melempar error untuk isi yang bukan JSON, jadi jenisnya dicek dulu.
        try {
            $payload = $this->request->is('json')
                ? $this->request->getJSON(true)
                : $this->request->getPost();
        } catch (Throwable) {
            $payload = null;
        }

        $reason = is_array($payload) ? ($payload['reason'] ?? '') : '';
        $reason = is_string($reason) ? trim($reason) : '';

        if ($reason === '') {
            return $this->fail(
                'Rejection reason is required.',
                422
            );
        }

        if (mb_strlen($reason) > 2000) {
            return $this->fail(
                'Rejection reason cannot exceed 2000 characters.',
                422
            );
        }

        return $this->decide($storeId, 'Rejected', $reason);
    }

    /**
     * Process seller approval decision safely.
     */
    private function decide(
        int $storeId,
        string $newStatus,
        ?string $reason
    ) {
        if ($storeId <= 0) {
            return $this->fail('Invalid store ID.', 400);
        }

        $adminId = (int) session()->get('user_id');

        if ($adminId <= 0) {
            return $this->fail('Admin session not found.', 401);
        }

        $db = db_connect();

        $db->transBegin();

        try {
            /*
             * Lock the store row while processing the decision.
             * This prevents simultaneous approval decisions.
             */
            $store = $db->query(
                'SELECT id, user_id, approval_status
                 FROM stores
                 WHERE id = ?
                 FOR UPDATE',
                [$storeId]
            )->getRowArray();

            if (!$store) {
                $db->transRollback();

                return $this->fail(
                    'Seller application not found.',
                    404
                );
            }

            $previousStatus = (string) $store['approval_status'];

            if ($previousStatus !== 'Pending') {
                $db->transRollback();

                return $this->fail(
                    'Only pending seller applications can be reviewed.',
                    409
                );
            }

            // Ensure the owner account still exists.
            $owner = $db->table('users')
                ->where('id', (int) $store['user_id'])
                ->get()
                ->getRowArray();

            if (!$owner) {
                $db->transRollback();

                return $this->fail(
                    'Seller owner account not found.',
                    404
                );
            }

            $now = date('Y-m-d H:i:s');

            /*
             * Update store approval status.
             *
             * approved_by and approved_at are populated
             * only when the application is approved.
             */
            $storeUpdate = [
                'approval_status' => $newStatus,
                'approved_by' => $newStatus === 'Approved'
                    ? $adminId
                    : null,
                'approved_at' => $newStatus === 'Approved'
                    ? $now
                    : null,
                'rejection_reason' => $reason,
                'updated_at' => $now,
            ];

            $db->table('stores')
                ->where('id', $storeId)
                ->update($storeUpdate);

            // Role mengikuti keputusan. Akun admin tidak pernah ikut berubah.
            $db->table('users')
                ->where('id', (int) $store['user_id'])
                ->whereIn('role', ['buyer', 'seller'])
                ->update([
                    'role' => $newStatus === 'Approved' ? 'seller' : 'buyer',
                    'updated_at' => $now,
                ]);

            /*
             * Record decision history.
             */
            $db->table('approval_logs')->insert([
                'entity_type' => 'seller',
                'entity_id' => $storeId,
                'action' => strtolower($newStatus),
                'previous_status' => $previousStatus,
                'new_status' => $newStatus,
                'reason' => $reason,
                'acted_by' => $adminId,
                'created_at' => $now,
            ]);

            if (!$db->transStatus()) {
                throw new \RuntimeException(
                    'Database transaction failed.'
                );
            }

            $db->transCommit();

            // tampil di halaman detail pengajuan
            session()->setFlashdata('success', $newStatus === 'Approved' ? 'This shop has been approved.' : 'This application has been rejected.');

            return $this->response->setJSON([
                'success' => true,
                'message' => $newStatus === 'Approved'
                    ? 'Seller application approved successfully.'
                    : 'Seller application rejected successfully.',
                'data' => [
                    'store_id' => $storeId,
                    'user_id' => (int) $store['user_id'],
                    'previous_status' => $previousStatus,
                    'approval_status' => $newStatus,
                    'approved_by' => $storeUpdate['approved_by'],
                    'approved_at' => $storeUpdate['approved_at'],
                    'rejection_reason' => $reason,
                    'acted_by' => $adminId,
                    'acted_at' => $now,
                ],
                'csrfHash' => csrf_hash(),
            ]);
        } catch (Throwable $e) {
            $db->transRollback();

            log_message(
                'error',
                'Seller approval error: {message}',
                ['message' => $e->getMessage()]
            );

            return $this->fail(
                'Unable to process seller approval.',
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
                'csrfHash' => csrf_hash(),
            ]);
    }
}
