<?php

namespace App\Controllers;

use App\Models\WishlistModel;

class WishlistController extends BaseController
{
    public function toggle()
    {
        $userId = (int) session()->get('user_id');

        if ($userId <= 0) {
            return $this->jsonResponse([
                'success' => false,
                'message' => 'Silakan login terlebih dahulu.',
                'csrfHash' => csrf_hash(),
            ], 401);
        }

        $productId = (int) $this->request->getPost('product_id');

        if ($productId <= 0) {
            return $this->jsonResponse([
                'success' => false,
                'message' => 'Product ID tidak valid.',
                'csrfHash' => csrf_hash(),
            ], 400);
        }

        $wishlist = new WishlistModel();

        $existing = $wishlist
            ->where('user_id', $userId)
            ->where('product_id', $productId)
            ->first();

        if ($existing) {
            $wishlist->delete($existing['id']);
            $isWishlisted = false;
        } else {
            // Hanya produk aktif yang boleh ditambahkan. Melepas produk nonaktif tetap boleh.
            $product = db_connect()->table('products')
                ->select('id')
                ->where('id', $productId)
                ->where('is_active', 1)
                ->where('deleted_at', null)
                ->get()
                ->getRowArray();

            if (!$product) {
                return $this->jsonResponse([
                    'success' => false,
                    'message' => 'Produk tidak ditemukan.',
                    'csrfHash' => csrf_hash(),
                ], 404);
            }

            $inserted = $wishlist->insert([
                'user_id' => $userId,
                'product_id' => $productId,
            ]);

            if (!$inserted) {
                return $this->jsonResponse([
                    'success' => false,
                    'message' => 'Produk gagal ditambahkan ke wishlist.',
                    'csrfHash' => csrf_hash(),
                ], 500);
            }

            $isWishlisted = true;
        }

        return $this->jsonResponse([
            'success' => true,
            'wishlisted' => $isWishlisted,
            'count' => $wishlist->countForUser($userId),
            'csrfHash' => csrf_hash(),
        ]);
    }

    public function index()
    {
        $userId = (int) session()->get('user_id');
        $wishlistModel = new WishlistModel();

        $wishlistProducts = $userId > 0
            ? $wishlistModel->getProductsForUser($userId)
            : [];

        $productIds = array_values(array_unique(array_map(
            static fn ($product) => (int) $product['id'],
            $wishlistProducts
        )));

        $variantsByProduct = [];

        if ($productIds !== []) {
            $variantRows = db_connect()
                ->table('product_variants')
                ->select('id, product_id, size, quantity')
                ->whereIn('product_id', $productIds)
                ->orderBy('size', 'ASC')
                ->get()
                ->getResultArray();

            foreach ($variantRows as $variant) {
                $productId = (int) $variant['product_id'];

                $variantsByProduct[$productId][] = [
                    'id' => (int) $variant['id'],
                    'size' => (string) $variant['size'],
                    'quantity' => max(0, (int) $variant['quantity']),
                ];
            }
        }

        foreach ($wishlistProducts as &$product) {
            $productId = (int) $product['id'];
            $product['priceValue'] = (float) ($product['price'] ?? 0);
            $product['price'] = '$' . number_format($product['priceValue'], 2);
            $product['category'] = $product['category'] ?: 'Uncategorized';
            $product['storeName'] = $product['storeName'] ?: 'Independent Seller';
            $product['image'] = (string) ($product['image'] ?? '');
            $product['type'] = !empty($product['is_vintage']) ? 'Vintage' : 'Ready Stock';
            $product['variants'] = $variantsByProduct[$productId] ?? [];
            $product['stockTotal'] = array_sum(array_column($product['variants'], 'quantity'));
        }
        unset($product);

        return view('wishlist/index', [
            'title' => 'My Wishlist - MuazaGo',
            'wishlistProducts' => $wishlistProducts,
        ]);
    }

    private function jsonResponse(array $data, int $status = 200)
    {
        return $this->response
            ->setStatusCode($status)
            ->setJSON($data);
    }
}
