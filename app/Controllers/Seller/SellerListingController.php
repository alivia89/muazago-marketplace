<?php

namespace App\Controllers\Seller;

use App\Controllers\BaseController;

/** Halaman Listings seller. Data dan perubahan produk tetap lewat SellerProductController (JSON). */
class SellerListingController extends BaseController
{
    public function index()
    {
        // Filter seller sudah memastikan toko ini ada dan Approved
        $store = db_connect()->table('stores')
            ->select('store_name, store_username')
            ->where('user_id', (int) session()->get('user_id'))
            ->get()->getRowArray();

        return view('seller/listings/index', ['title' => 'Listings', 'store' => $store]);
    }
}
