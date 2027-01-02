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

        // Status produk dan toko hanya dibaca (untuk link ke halaman produk), bukan filter: riwayat tetap memuat produk terhapus
        return db_connect()->table('order_items oi')
            ->select(
                'oi.order_id, oi.quantity, oi.price, p.id AS product_id, p.name, p.is_active, p.deleted_at,
                 s.approval_status, s.is_active AS storeActive, v.size,
                 (SELECT pi.image_url FROM product_images pi WHERE pi.product_id = oi.product_id ORDER BY pi.id ASC LIMIT 1) AS image',
                false
            )
            ->join('products p', 'p.id = oi.product_id', 'left')
            ->join('stores s', 's.id = p.store_id', 'left')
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
        $db = db_connect();

        $methods = [];
        $cards = [];
        $linkedIds = [];
        $payment = null;

        if ($order['status'] === 'Awaiting Payment') {
            $methods = $db->table('payment_methods')->where('status', 1)->orderBy('id', 'ASC')->get()->getResultArray();

            if ($db->tableExists('linked_payments')) {
                $linkedIds = array_map('intval', array_column(
                    $db->table('linked_payments')->select('payment_method_id')->where('user_id', $this->userId())->get()->getResultArray(),
                    'payment_method_id'
                ));
            }

            if ($db->tableExists('payment_cards')) {
                $cards = (new \App\Models\PaymentCardModel())->forUser($this->userId());
            }
        }

        if (in_array($order['status'], ['Paid', 'Shipped', 'Completed'], true)) {
            $payment = $db->table('payments p')
                ->select('p.amount, p.paid_at, p.payment_status, m.name AS methodName, c.code AS currency')
                ->join('payment_methods m', 'm.id = p.payment_method_id', 'left')
                ->join('currencies c', 'c.id = p.currency_id', 'left')
                ->where('p.order_id', $id)->orderBy('p.id', 'DESC')
                ->get()->getRowArray();
        }

        return view('order/show', [
            'title'   => 'Order MZ-' . str_pad((string) $id, 6, '0', STR_PAD_LEFT) . ' - MuazaGo',
            'order'   => $order,
            'items'   => $this->itemsFor([$id]),
            'methods' => $methods,
            'linkedIds' => $linkedIds,
            'cards'   => $cards,
            'payment' => $payment,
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

    /**
     * Pembayaran SIMULASI: tidak ada uang sungguhan yang berpindah.
     * Hanya bisa dilakukan saat status 'Awaiting Payment' (seller sudah menyetujui dan mengisi ongkir).
     */
    public function pay(int $id)
    {
        $order = $this->findOwnOrder($id);
        $back = redirect()->to(site_url('orders/' . $id));

        if ($order['status'] !== 'Awaiting Payment' || ! isset($order['shipping_cost']) || $order['shipping_cost'] === null) {
            return $back->with('error', 'This order is not ready for payment.');
        }

        $db = db_connect();

        $method = $db->table('payment_methods')
            ->where('id', (int) $this->request->getPost('payment_method_id'))
            ->where('status', 1)->get()->getRowArray();

        if (! $method) {
            return $back->with('error', 'Please choose a payment method.');
        }

        // Kartu kredit: wajib memilih salah satu kartu demo milik sendiri
        if ($method['code'] === 'credit_card') {
            $card = $db->tableExists('payment_cards')
                ? (new \App\Models\PaymentCardModel())->where('user_id', $this->userId())->find((int) $this->request->getPost('card_id'))
                : null;

            if (! $card) {
                return $back->with('error', 'Choose a saved demo card, or add one in your profile first.');
            }
        }

        $currency = $db->table('currencies')->where('code', 'USD')->get()->getRowArray();

        if (! $currency) {
            return $back->with('error', 'Payment is not available right now (currency missing).');
        }

        $amount = (float) $order['total_amount'] + (float) $order['shipping_cost'];
        $now = date('Y-m-d H:i:s');

        $db->transBegin();

        try {
            // pindah status hanya jika masih 'Awaiting Payment' (cegah bayar dua kali)
            $db->table('orders')->where('id', $id)->where('buyer_id', $this->userId())->where('status', 'Awaiting Payment')
                ->update(['status' => 'Paid', 'updated_at' => $now]);

            if ($db->affectedRows() !== 1) {
                throw new \RuntimeException('This order has already been paid.');
            }

            $db->table('payments')->insert([
                'order_id'          => $id,
                'payment_method_id' => (int) $method['id'],
                'amount'            => $amount,
                'currency_id'       => (int) $currency['id'],
                'payment_status'    => 'Paid',
                'paid_at'           => $now,
                'created_at'        => $now,
            ]);

            $db->transCommit();
        } catch (\Throwable $e) {
            $db->transRollback();
            log_message('error', 'Payment failed: ' . $e->getMessage());

            return $back->with('error', $e instanceof \RuntimeException ? $e->getMessage() : 'Payment could not be completed. Please try again.');
        }

        return $back->with('success', 'Payment received (simulation). Thank you!');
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