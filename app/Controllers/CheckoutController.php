<?php

namespace App\Controllers;

use App\Libraries\CartService;
use App\Models\AddressModel;

class CheckoutController extends BaseController
{
    private function userId(): int
    {
        return (int) session()->get('user_id');
    }

    /** Item yang sedang di-checkout: Buy Now (session) atau item terpilih dari keranjang. */
    private function loadItems(): array
    {
        $svc = new CartService();
        $buyNow = session()->get('buy_now');

        if ($buyNow) {
            return $svc->productItem((int) $buyNow['product_id'], $buyNow['variant_id'] ?: null, (int) $buyNow['quantity']);
        }

        return $svc->items($this->userId(), (array) session()->get('checkout_items'));
    }

    public function index()
    {
        $items = $this->loadItems();

        if ($items === []) {
            return redirect()->to(site_url('cart'));
        }

        // Produk dinonaktifkan atau dihapus seller, atau tokonya dinonaktifkan admin, setelah pembeli masuk checkout.
        if (in_array(false, array_column($items, 'available'), true)) {
            session()->remove(['checkout_items', 'buy_now']);

            return redirect()->to(site_url('cart'))
                ->with('error', 'One or more items in your order are no longer available.');
        }

        // Satu order per toko (cart/checkout sudah membatasi satu toko).
        $orders = [];
        $subtotal = 0;
        $totalQuantity = 0;

        foreach ($items as $item) {
            $key = (string) $item['store_id'];
            $orders[$key] ??= ['storeName' => $item['storeName'], 'items' => [], 'subtotal' => 0];

            $line = $item['price'] * $item['quantity'];
            $orders[$key]['items'][] = $item;
            $orders[$key]['subtotal'] += $line;
            $subtotal += $line;
            $totalQuantity += $item['quantity'];
        }

        return view('checkout/index', [
            'title'         => 'Checkout - MuazaGo',
            'orders'        => array_values($orders),
            'subtotal'      => $subtotal,
            'totalQuantity' => $totalQuantity,
            'addresses'     => (new AddressModel())->forUser($this->userId()),
        ]);
    }

    public function place()
    {
        $userId = $this->userId();
        $items = $this->loadItems();

        if ($items === []) {
            return redirect()->to(site_url('cart'));
        }

        $address = (new AddressModel())->where('user_id', $userId)->find((int) $this->request->getPost('address'));

        if (! $address) {
            return redirect()->to(site_url('checkout'))->with('error', 'Please choose a delivery address before placing your order.');
        }

        $shippingText = implode("\n", array_filter([
            $address['recipient'],
            $address['phone'],
            trim($address['street'] . (! empty($address['unit']) ? ', ' . $address['unit'] : '')),
            trim($address['city'] . (! empty($address['region']) ? ', ' . $address['region'] : '') . (! empty($address['postal']) ? ' ' . $address['postal'] : '')),
            $address['country'],
        ]));

        // kelompokkan per toko
        $groups = [];
        foreach ($items as $item) {
            $groups[(int) $item['store_id']][] = $item;
        }

        $db = db_connect();
        $now = date('Y-m-d H:i:s');
        $orderIds = [];

        $db->transBegin();

        try {
            // Cek ulang dengan baris terkunci, supaya produk atau tokonya tidak bisa
            // dinonaktifkan atau dihapus di tengah proses pembuatan pesanan.
            $productIds = array_values(array_unique(array_map(static fn ($i) => (int) $i['product_id'], $items)));
            $active = $db->query(
                "SELECT p.id FROM products p JOIN stores s ON s.id = p.store_id
                 WHERE p.id IN ? AND p.is_active = 1 AND p.deleted_at IS NULL
                   AND s.approval_status = 'Approved' AND s.is_active = 1
                 ORDER BY p.id FOR UPDATE",
                [$productIds]
            )->getResultArray();

            if (count($active) !== count($productIds)) {
                throw new \RuntimeException('One or more items in your order are no longer available.');
            }

            foreach ($groups as $storeId => $groupItems) {
                $total = 0;

                foreach ($groupItems as $item) {
                    $total += $item['price'] * $item['quantity'];

                    if ($item['variant_id']) {
                        // Stok hanya DICEK di sini. Pengurangan stok terjadi saat seller menyetujui pesanan.
                        $row = $db->query('SELECT quantity FROM product_variants WHERE id = ?', [$item['variant_id']])->getRowArray();

                        if (! $row || (int) $row['quantity'] < $item['quantity']) {
                            throw new \RuntimeException('"' . $item['name'] . '" (' . $item['size'] . ') no longer has enough stock. Please update your cart.');
                        }
                    }
                }

                $db->table('orders')->insert([
                    'buyer_id'         => $userId,
                    'store_id'         => $storeId,
                    'shipping_address' => $shippingText,
                    'total_amount'     => $total,
                    'status'           => 'Pending Approval',
                    'created_at'       => $now,
                    'updated_at'       => $now,
                ]);

                $orderId = (int) $db->insertID();
                $orderIds[] = $orderId;

                foreach ($groupItems as $item) {
                    $db->table('order_items')->insert([
                        'order_id'   => $orderId,
                        'product_id' => $item['product_id'],
                        'variant_id' => $item['variant_id'] ?: null,
                        'quantity'   => $item['quantity'],
                        'price'      => $item['price'],
                        'created_at' => $now,
                    ]);
                }
            }

            // item keranjang yang sudah dibeli dihapus (Buy Now tidak lewat keranjang)
            $cartItemIds = array_values(array_filter(array_map(static fn ($i) => (int) $i['id'], $items)));
            if ($cartItemIds !== []) {
                $db->table('cart_items')->whereIn('id', $cartItemIds)->delete();
            }

            $db->transCommit();
        } catch (\Throwable $e) {
            $db->transRollback();
            log_message('error', 'Place order failed: ' . $e->getMessage());

            $message = $e instanceof \RuntimeException
                ? $e->getMessage()
                : 'We could not place your order. Please try again.';

            return redirect()->to(site_url('checkout'))->with('error', $message);
        }

        session()->remove(['checkout_items', 'buy_now']);

        return redirect()->to(site_url('orders/' . $orderIds[0] . '/confirmation'));
    }
}