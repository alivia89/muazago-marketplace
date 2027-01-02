<?php

namespace App\Controllers\Admin;

use App\Controllers\BaseController;
use App\Models\AdminStoreModel;
use CodeIgniter\Exceptions\PageNotFoundException;
use Throwable;

/** Seller Management: toko yang sudah disetujui, bisa dinonaktifkan dan diaktifkan lagi (K5). */
class SellerManagementController extends BaseController
{
    private const STATUSES = ['active' => 'Active', 'inactive' => 'Inactive'];

    /** Daftar toko, bisa dicari (?q=) dan difilter (?status=active|inactive). */
    public function index()
    {
        $q = AdminStoreModel::searchTerm($this->request->getGet('q'));
        $status = $this->request->getGet('status');
        $status = is_string($status) && isset(self::STATUSES[$status]) ? $status : '';

        $stores = (new AdminStoreModel())->stores($q)
            ->where('s.approval_status', 'Approved')
            ->orderBy('s.id', 'DESC')
            ->get()->getResultArray();

        // Angka di tab mengikuti kata pencarian
        $counts = ['' => count($stores), 'active' => 0, 'inactive' => 0];
        foreach ($stores as $store) {
            $counts[(int) $store['is_active'] === 1 ? 'active' : 'inactive']++;
        }

        if ($status !== '') {
            $stores = array_filter($stores, static fn (array $s): bool => ((int) $s['is_active'] === 1) === ($status === 'active'));
        }

        return view('admin/shops/index', [
            'title'  => 'Seller Management',
            'stores' => $stores,
            'counts' => $counts,
            'tabs'   => ['' => 'All'] + self::STATUSES,
            'q'      => $q,
            'status' => $status,
        ]);
    }

    /** Detail toko dan pemiliknya. Pengajuan yang belum disetujui ada di Seller Applications. */
    public function show(int $storeId)
    {
        $model = new AdminStoreModel();
        $store = $model->stores()
            ->where('s.id', $storeId)
            ->where('s.approval_status', 'Approved')
            ->get()->getRowArray();

        if ($store === null) {
            throw PageNotFoundException::forPageNotFound();
        }

        return view('admin/shops/show', [
            'title'       => 'Manage seller',
            'store'       => $store,
            'totalOrders' => db_connect()->table('orders')->where('store_id', $storeId)->countAllResults(),
            'history'     => $model->history($storeId),
        ]);
    }

    /** POST admin/sellers/{id}/toggle-active. Menerima is_active 0 atau 1, bukan membalik status. */
    public function toggleActive(int $storeId)
    {
        $value = $this->request->getPost('is_active');
        if ($value !== '0' && $value !== '1') {
            return $this->reply(422, 'Send is_active as 0 or 1.');
        }

        $label = $value === '1' ? 'Active' : 'Inactive';
        $db = db_connect();
        $db->transBegin();

        try {
            // Syarat status lama mencegah dua aksi bersamaan saling menimpa atau tercatat dua kali
            $now = date('Y-m-d H:i:s');
            $updated = $db->table('stores')
                ->where('id', $storeId)
                ->where('approval_status', 'Approved')
                ->where('is_active', $value === '1' ? 0 : 1)
                ->update(['is_active' => (int) $value, 'updated_at' => $now]);

            if (! $updated) {
                throw new \RuntimeException('Store update failed.');
            }

            if ($db->affectedRows() !== 1) {
                $db->transRollback();
                $exists = $db->table('stores')->where('id', $storeId)->where('approval_status', 'Approved')->countAllResults() > 0;

                return $exists
                    ? $this->reply(409, 'This shop is already ' . strtolower($label) . '. Please reload the page.')
                    : $this->reply(404, 'Approved shop not found.');
            }

            $db->table('approval_logs')->insert([
                'entity_type'     => 'seller',
                'entity_id'       => $storeId,
                'action'          => $value === '1' ? 'activated' : 'deactivated',
                'previous_status' => $value === '1' ? 'Inactive' : 'Active',
                'new_status'      => $label,
                'reason'          => null,
                'acted_by'        => (int) session()->get('user_id'),
                'created_at'      => $now,
            ]);

            if (! $db->transStatus() || ! $db->transCommit()) {
                throw new \RuntimeException('Commit failed.');
            }
        } catch (Throwable $e) {
            $db->transRollback();
            log_message('error', 'Change store status failed: {message}', ['message' => $e->getMessage()]);

            return $this->reply(500, 'Could not update this shop. Please try again.');
        }

        session()->setFlashdata('success', $value === '1' ? 'This shop is active again.' : 'This shop has been deactivated.');

        return $this->reply(200, 'Shop updated.', ['store_id' => $storeId, 'is_active' => (int) $value]);
    }

    private function reply(int $status, string $message, array $data = [])
    {
        return $this->response->setStatusCode($status)->setJSON([
            'success'  => $status < 400,
            'message'  => $message,
            'data'     => $data,
            'csrfHash' => csrf_hash(),
        ]);
    }
}
