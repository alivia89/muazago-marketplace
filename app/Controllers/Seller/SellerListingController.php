<?php

namespace App\Controllers\Seller;

use App\Controllers\BaseController;
use App\Models\SellerProductModel;
use CodeIgniter\Exceptions\PageNotFoundException;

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
            'store'    => $this->store($userId),
            'products' => $products,
            'counts'   => $counts,
            'tabs'     => ['' => 'All'] + self::STATUSES,
            'q'        => $q,
            'status'   => $status,
        ]);
    }

    /** Form tambah. Dikirim seller-listings.js ke POST seller/products. */
    public function create()
    {
        return $this->form('New listing', null);
    }

    /** Form edit. Dikirim seller-listings.js ke POST seller/products/{id}. */
    public function edit(int $id)
    {
        $model = new SellerProductModel();
        $product = $model->detailForStore($model->approvedStoreId((int) session()->get('user_id')), $id);

        // Produk toko lain dan produk terhapus sama-sama dianggap tidak ada
        if ($product === null) {
            throw PageNotFoundException::forPageNotFound();
        }

        return $this->form('Edit listing', $product);
    }

    /** $product null berarti form tambah. */
    private function form(string $title, ?array $product): string
    {
        return view('seller/listings/form', [
            'title'      => $title,
            'store'      => $this->store((int) session()->get('user_id')),
            'categories' => db_connect()->table('categories')->select('id, name')->orderBy('name')->get()->getResultArray(),
            'product'    => $product,
        ]);
    }

    /** Filter seller sudah memastikan toko ini ada dan Approved. */
    private function store(int $userId): array
    {
        return db_connect()->table('stores')
            ->select('store_name, store_username')
            ->where('user_id', $userId)
            ->get()->getRowArray();
    }
}
