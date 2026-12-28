<?php

namespace App\Controllers;

use App\Libraries\CartService;

class CartController extends BaseController
{
    private function userId(): int
    {
        return (int) session()->get('user_id');
    }

    private function json(array $data, int $status = 200)
    {
        $data['csrfHash'] = csrf_hash();

        return $this->response->setStatusCode($status)->setJSON($data);
    }

    /** Baca product_id, variant_id, quantity dari POST lalu validasi. */
    private function readSelection(): array
    {
        $productId = (int) $this->request->getPost('product_id');
        $variantId = (int) $this->request->getPost('variant_id') ?: null;
        $quantity = (int) ($this->request->getPost('quantity') ?: 1);

        if ($productId <= 0 || $quantity < 1 || $quantity > CartService::MAX_QTY) {
            return [null, null, null, 'Invalid request.'];
        }

        $check = (new CartService())->resolve($productId, $variantId);

        return [$productId, $check['variant_id'], $quantity, $check['error'], $check['max']];
    }

    public function index()
    {
        $svc = new CartService();
        $stores = [];

        foreach ($svc->items($this->userId()) as $item) {
            $storeId = (string) $item['store_id'];

            $stores[$storeId] ??= [
                'store_id'  => $storeId,
                'storeName' => $item['storeName'],
                'items'     => [],
            ];
            $stores[$storeId]['items'][] = $item;
        }

        $cartStores = array_values($stores);

        return view('cart/index', [
            'title'          => 'Shopping Cart - MuazaGo',
            'cartStores'     => $cartStores,
            'defaultStoreId' => $cartStores[0]['store_id'] ?? '',
        ]);
    }

    /** Daftar ukuran sebuah produk (publik) untuk pop-up pilih ukuran. */
    public function variants(int $id)
    {
        $active = db_connect()->table('products')
            ->where('id', $id)
            ->where('is_active', 1)
            ->where('deleted_at', null)
            ->countAllResults() > 0;

        if (! $active) {
            return $this->json(['success' => false, 'message' => 'This product is no longer available.'], 404);
        }

        $rows = db_connect()->table('product_variants')
            ->select('id, size, quantity')
            ->where('product_id', $id)
            ->orderBy('id', 'ASC')
            ->get()->getResultArray();

        return $this->json([
            'success'  => true,
            'variants' => array_map(static fn ($r) => [
                'id' => (int) $r['id'], 'size' => (string) $r['size'], 'quantity' => (int) $r['quantity'],
            ], $rows),
        ]);
    }

    public function add()
    {
        [$productId, $variantId, $quantity, $error, $max] = $this->readSelection() + [4 => null, 5 => null];

        if ($error) {
            return $this->json(['success' => false, 'message' => $error], 422);
        }

        $svc = new CartService();
        $db = db_connect();
        $cartId = $svc->cartId($this->userId(), true);

        $lookup = $db->table('cart_items')->where('cart_id', $cartId)->where('product_id', $productId);
        $variantId ? $lookup->where('variant_id', $variantId) : $lookup->where('variant_id IS NULL', null, false);
        $existing = $lookup->get()->getRowArray();

        $newQty = (int) ($existing['quantity'] ?? 0) + $quantity;

        if ($newQty > $max) {
            return $this->json([
                'success' => false,
                'message' => 'Only ' . $max . ' available. You already have ' . (int) ($existing['quantity'] ?? 0) . ' in your cart.',
            ], 422);
        }

        $now = date('Y-m-d H:i:s');

        if ($existing) {
            $db->table('cart_items')->where('id', $existing['id'])->update(['quantity' => $newQty, 'updated_at' => $now]);
        } else {
            $db->table('cart_items')->insert([
                'cart_id' => $cartId, 'product_id' => $productId, 'variant_id' => $variantId,
                'quantity' => $quantity, 'created_at' => $now, 'updated_at' => $now,
            ]);
        }

        return $this->json(['success' => true, 'message' => 'Added to cart.', 'count' => $svc->count($this->userId())]);
    }

    public function update()
    {
        $svc = new CartService();
        $itemId = (int) $this->request->getPost('item_id');
        $quantity = (int) $this->request->getPost('quantity');
        $item = $svc->items($this->userId(), [$itemId])[0] ?? null;

        if (! $item || $quantity < 1) {
            return $this->json(['success' => false, 'message' => 'Item not found.'], 404);
        }

        if (! $item['available']) {
            return $this->json(['success' => false, 'message' => 'This product is no longer available.', 'quantity' => $item['quantity']], 422);
        }

        if ($quantity > $item['stock']) {
            return $this->json(['success' => false, 'message' => 'Only ' . $item['stock'] . ' available.', 'quantity' => $item['quantity']], 422);
        }

        db_connect()->table('cart_items')->where('id', $itemId)
            ->update(['quantity' => $quantity, 'updated_at' => date('Y-m-d H:i:s')]);

        return $this->json(['success' => true, 'quantity' => $quantity, 'count' => $svc->count($this->userId())]);
    }

    public function remove()
    {
        $svc = new CartService();
        $itemId = (int) $this->request->getPost('item_id');

        if ($svc->items($this->userId(), [$itemId]) === []) {
            return $this->json(['success' => false, 'message' => 'Item not found.'], 404);
        }

        db_connect()->table('cart_items')->where('id', $itemId)->delete();

        return $this->json(['success' => true, 'count' => $svc->count($this->userId())]);
    }

    /** Item terpilih dari halaman cart -> checkout (hanya satu toko). */
    public function checkout()
    {
        $ids = array_values(array_unique(array_map('intval', (array) $this->request->getPost('items'))));
        $items = $ids ? (new CartService())->items($this->userId(), $ids) : [];

        if ($items === [] || count($items) !== count($ids)) {
            return redirect()->to(site_url('cart'));
        }

        // Produk yang dinonaktifkan atau dihapus seller tidak boleh lanjut ke checkout.
        if (in_array(false, array_column($items, 'available'), true)) {
            return redirect()->to(site_url('cart'))
                ->with('error', 'Some items are no longer available. Please remove them before checking out.');
        }

        if (count(array_unique(array_column($items, 'store_id'))) > 1) {
            return redirect()->to(site_url('cart'));
        }

        session()->remove('buy_now');
        session()->set('checkout_items', $ids);

        return redirect()->to(site_url('checkout'));
    }

    /** Buy Now: satu produk langsung ke checkout, tanpa masuk keranjang. */
    public function buyNow()
    {
        [$productId, $variantId, $quantity, $error, $max] = $this->readSelection() + [4 => null, 5 => null];

        if ($error) {
            return $this->json(['success' => false, 'message' => $error], 422);
        }

        if ($quantity > $max) {
            return $this->json(['success' => false, 'message' => 'Only ' . $max . ' available.'], 422);
        }

        session()->remove('checkout_items');
        session()->set('buy_now', ['product_id' => $productId, 'variant_id' => $variantId, 'quantity' => $quantity]);

        return $this->json(['success' => true, 'redirect' => site_url('checkout')]);
    }
}
