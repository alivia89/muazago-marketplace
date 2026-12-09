<?php

namespace App\Controllers;

use App\Models\ProductModel;
use App\Models\WishlistModel;
use CodeIgniter\Exceptions\PageNotFoundException;

class ProductController extends BaseController
{
    protected ProductModel $productModel;

    public function __construct()
    {
        $this->productModel = new ProductModel();
    }

    public function show($id)
    {
        $product = $this->productModel->getProductDetail((int) $id);

        if (!$product) {
            throw PageNotFoundException::forPageNotFound(
                'Produk tidak ditemukan.'
            );
        }

        $images = $this->productModel->getProductImages((int) $id);

        $variants = $this->productModel->getProductVariants((int) $id);

        $userId = (int) session()->get('user_id');
        $isWishlisted = false;

        if ($userId > 0) {
            $isWishlisted = (new WishlistModel())
                ->where('user_id', $userId)
                ->where('product_id', (int) $id)
                ->countAllResults() > 0;
        }

        return view('product/detail', [
            'title' => $product['name'] . ' - MuazaGo',
            'product' => $product,
            'productImages' => $images,
            'productVariants' => $variants,
            'isWishlisted' => $isWishlisted,
        ]);
    }
}
