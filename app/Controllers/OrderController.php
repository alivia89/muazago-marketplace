<?php

namespace App\Controllers;

use CodeIgniter\Exceptions\PageNotFoundException;

class OrderController extends BaseController
{
    private function userId(): int
    {
        return (int) session()->get('user_id');
    }

    /** Pesanan milik user yang sedang login, atau 404. */
    private function findOwnOrder(int $id): array
    {
        $order = db_connect()->table('orders o')
            ->select('o.*, s.store_name AS storeName')
            ->join('stores s', 's.id = o.store_id', 'left')
            ->where('o.id', $id)
            ->where('o.buyer_id', $this->userId())
            ->get()->getRowArray();

        if (! $order) {
            throw PageNotFoundException::forPageNotFound();
        }

        return $order;
    }

    private function itemsFor(array $orderIds): array
    {
        if ($orderIds === []) {
            return [];
        }

        return db_connect()->table('order_items oi')
            ->select(
                'oi.order_id, oi.quantity, oi.price, p.id AS product_id, p.name, v.size,
                 (SELECT pi.image_url FROM product_images pi WHERE pi.product_id = oi.product_id ORDER BY pi.id ASC LIMIT 1) AS image',
                false
            )
            ->join('products p', 'p.id = oi.product_id', 'left')
            ->join('product_variants v', 'v.id = oi.variant_id', 'left')
            ->whereIn('oi.order_id', $orderIds)
            ->orderBy('oi.id', 'ASC')
            ->get()->getResultArray();
    }

    /** Daftar pesanan pembeli (bisa difilter dengan ?status=...). */
    public function index()
    {
        $db = db_connect();
        $status = trim((string) $this->request->getGet('status'));

        // Daftar status diambil dari pesanan milik user sendiri
        $statuses = array_column(
            $db->table('orders')->select('status')->distinct()
                ->where('buyer_id', $this->userId())->orderBy('status')->get()->getResultArray(),
            'status'
        );

        $builder = $db->table('orders o')
            ->select('o.*, s.store_name AS storeName')
            ->join('stores s', 's.id = o.store_id', 'left')
            ->where('o.buyer_id', $this->userId());

        if ($status !== '' && in_array($status, $statuses, true)) {
            $builder->where('o.status', $status);
        } else {
            $status = '';
        }

        $orders = $builder->orderBy('o.id', 'DESC')->limit(50)->get()->getResultArray();

        $itemsByOrder = [];
        foreach ($this->itemsFor(array_column($orders, 'id')) as $item) {
            $itemsByOrder[(int) $item['order_id']][] = $item;
        }

        return view('order/index', [
            'title'        => 'My Orders - MuazaGo',
            'orders'       => $orders,
            'itemsByOrder' => $itemsByOrder,
            'statuses'     => $statuses,
            'status'       => $status,
        ]);
    }

    /** Detail satu pesanan. */
    public function show(int $id)
    {
        $order = $this->findOwnOrder($id);

        return view('order/show', [
            'title' => 'Order MZ-' . str_pad((string) $id, 6, '0', STR_PAD_LEFT) . ' - MuazaGo',
            'order' => $order,
            'items' => $this->itemsFor([$id]),
        ]);
    }

    /** Pembeli boleh membatalkan selama seller belum menyetujui (stok belum dikurangi). */
    public function cancel(int $id)
    {
        $this->findOwnOrder($id);

        $db = db_connect();
        $db->table('orders')
            ->where('id', $id)
            ->where('buyer_id', $this->userId())
            ->where('status', 'Pending Approval')
            ->update(['status' => 'Cancelled', 'updated_at' => date('Y-m-d H:i:s')]);

        $redirect = redirect()->to(site_url('orders/' . $id));

        return $db->affectedRows() === 1
            ? $redirect->with('success', 'Your order has been cancelled.')
            : $redirect->with('error', 'This order can no longer be cancelled.');
    }

    /** Halaman setelah Place order. */
    public function confirmation(int $id)
    {
        return view('order/confirmation', [
            'title' => 'Order Placed - MuazaGo',
            'order' => $this->findOwnOrder($id),
            'items' => $this->itemsFor([$id]),
        ]);
    }
}