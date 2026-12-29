<?php

namespace App\Controllers\Seller;

use App\Controllers\BaseController;
use App\Models\SellerProductModel;

/** Halaman Listings seller. Data dan perubahan produk tetap lewat SellerProductController (JSON). */
class SellerListingController extends BaseController
{
    private const STATUSES = ['active' => 'Active', 'inactive' => 'Inactive'];

    /** Daftar produk, bisa dicari (?q=) dan difilter (?status=active|inactive). */
    public function index()
    {
        $userId = (int) session()->get('user_id');
        $q = $this->request->getGet('q');
        $q = is_string($q) && mb_check_encoding($q, 'UTF-8') ? mb_substr(trim($q), 0, 150) : '';
        $status = $this->request->getGet('status');
        $status = is_string($status) && isset(self::STATUSES[$status]) ? $status : '';

        // Filter seller sudah memastikan toko ini ada dan Approved
        $store = db_connect()->table('stores')
            ->select('store_name, store_username')
            ->where('user_id', $userId)
            ->get()->getRowArray();

        $model = new SellerProductModel();
        $products = $model->listForStore($model->approvedStoreId($userId), $q);

        // Angka di tab mengikuti kata pencarian
        $counts = ['' => count($products), 'active' => 0, 'inactive' => 0];
        foreach ($products as $product) {
            $counts[$product['is_active'] === 1 ? 'active' : 'inactive']++;
        }

        if ($status !== '') {
            $products = array_filter($products, static fn (array $p): bool => $p['status'] === self::STATUSES[$status]);
        }

        return view('seller/listings/index', [
            'title'    => 'Listings',
            'store'    => $store,
            'products' => $products,
            'counts'   => $counts,
            'tabs'     => ['' => 'All'] + self::STATUSES,
            'q'        => $q,
            'status'   => $status,
        ]);
    }
}
