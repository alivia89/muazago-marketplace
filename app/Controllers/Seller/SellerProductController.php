<?php

namespace App\Controllers\Seller;

use App\Controllers\BaseController;
use App\Models\SellerProductModel;

class SellerProductController extends BaseController
{
    public function index()
    {
        return $this->readProducts(null);
    }

    public function show(int $id)
    {
        return $this->readProducts($id);
    }

    private function readProducts(?int $id)
    {
        $model = new SellerProductModel();
        $storeId = $model->approvedStoreId((int) session()->get('user_id'));
        $response = $this->response->setHeader('Cache-Control', 'private, no-store');

        if ($storeId < 1) {
            return $response->setStatusCode(403)->setJSON([
                'success' => false,
                'message' => 'A single approved store is required.',
            ]);
        }

        if ($id === null) {
            $rows = $model->listForStore($storeId);
            return $response->setJSON([
                'success' => true,
                'store_id' => $storeId,
                'total' => count($rows),
                'data' => $rows,
            ]);
        }

        $product = $model->detailForStore($storeId, $id);
        if ($product === null) {
            return $response->setStatusCode(404)->setJSON([
                'success' => false,
                'message' => 'Product not found.',
            ]);
        }

        return $response->setJSON(['success' => true, 'data' => $product]);
    }

    public function optionsForCreate()
    {
        return $this->response->setHeader('Cache-Control', 'private, no-store')->setJSON([
            'categories' => db_connect()->table('categories')->select('id, name')->get()->getResultArray(),
            'token' => csrf_token(),
            'hash' => csrf_hash(),
        ]);
    }

    public function create()
    {
        $model = new SellerProductModel();
        $storeId = $model->approvedStoreId((int) session()->get('user_id'));
        if (!$storeId) {
            return $this->reply(403, 'An approved store is required.');
        }

        $db = db_connect();
        $paths = [];
        $started = false;
        try {
            [$product, $variants] = (new \App\Libraries\SellerProductInput())
                ->parse($this->request->getPost());
            if (!$db->table('categories')->where('id', $product['category_id'])->countAllResults()) {
                throw new \InvalidArgumentException('Choose an existing category.');
            }

            $files = $this->request->getFileMultiple('images') ?? [];
            if (count($files) < 1 || count($files) > 5) {
                throw new \InvalidArgumentException('Upload 1 to 5 images.');
            }
            foreach ($files as $file) {
                $paths[] = $this->savePhoto($file);
            }

            if (!$db->transBegin()) {
                throw new \RuntimeException('Transaction unavailable.');
            }
            $started = true;
            $now = date('Y-m-d H:i:s');
            $product += ['store_id' => $storeId, 'created_at' => $now, 'updated_at' => $now];
            if (!$db->table('products')->insert($product)) {
                throw new \RuntimeException('Product insert failed.');
            }
            $id = (int) $db->insertID();
            if ($id < 1) {
                throw new \RuntimeException('Missing product ID.');
            }
            foreach ($variants as $variant) {
                if (!$db->table('product_variants')->insert($variant + [
                    'product_id' => $id, 'created_at' => $now, 'updated_at' => $now,
                ])) {
                    throw new \RuntimeException('Variant insert failed.');
                }
            }
            foreach ($paths as $path) {
                if (!$db->table('product_images')->insert([
                    'product_id' => $id, 'image_url' => $path, 'created_at' => $now,
                ])) {
                    throw new \RuntimeException('Image insert failed.');
                }
            }
            if (!$db->transStatus() || !$db->transCommit()) {
                throw new \RuntimeException('Commit failed.');
            }
        } catch (\Throwable $e) {
            if ($started) {
                $db->transRollback();
            }
            foreach ($paths as $path) {
                if (is_file(FCPATH . $path)) {
                    unlink(FCPATH . $path);
                }
            }
            if (!$started && $e instanceof \InvalidArgumentException) {
                return $this->reply(422, $e->getMessage());
            }
            log_message('error', 'Create product failed: ' . $e->getMessage());
            return $this->reply(500, 'Could not save product. Check server logs.');
        }

        session()->setFlashdata('success', 'Your listing is now live.'); // tampil di halaman Listings

        return $this->reply(201, 'Product created.', ['product_id' => $id, 'store_id' => $storeId]);
    }

    public function update(int $id)
    {
        $storeId = (new SellerProductModel())->approvedStoreId((int) session()->get('user_id'));
        if (!$storeId) {
            return $this->reply(403, 'An approved store is required.');
        }

        $db = db_connect();
        if (!$db->transBegin()) {
            return $this->reply(500, 'Could not update product. Check server logs.');
        }
        try {
            // Kunci baris produk selama diedit; store_id mencegah akses produk toko lain.
            $current = $db->query(
                'SELECT product_type FROM ' . $db->prefixTable('products')
                . ' WHERE id = ? AND store_id = ? AND deleted_at IS NULL FOR UPDATE',
                [$id, $storeId]
            )->getRowArray();
            if (!$current) {
                $db->transRollback();
                return $this->reply(404, 'Product not found.');
            }

            $existing = $db->table('product_variants')->select('id, size')
                ->where('product_id', $id)->get()->getResultArray();
            $post = $this->request->getPost();
            unset($post[csrf_token()]);
            [$product, $updates, $inserts] = (new \App\Libraries\SellerProductInput())
                ->parseUpdate($post, (string) $current['product_type'], $existing);
            if (!$db->table('categories')->where('id', $product['category_id'])->countAllResults()) {
                throw new \InvalidArgumentException('Choose an existing category.');
            }

            $now = date('Y-m-d H:i:s');
            if (!$db->table('products')->where('id', $id)->where('store_id', $storeId)
                ->update($product + ['updated_at' => $now])) {
                throw new \RuntimeException('Product update failed.');
            }
            foreach ($updates as $variantId => $quantity) {
                if (!$db->table('product_variants')->where('id', $variantId)->where('product_id', $id)
                    ->update(['quantity' => $quantity, 'updated_at' => $now])) {
                    throw new \RuntimeException('Variant update failed.');
                }
            }
            foreach ($inserts as $variant) {
                if (!$db->table('product_variants')->insert($variant + [
                    'product_id' => $id, 'created_at' => $now, 'updated_at' => $now,
                ])) {
                    throw new \RuntimeException('Variant insert failed.');
                }
            }
            if (!$db->transStatus() || !$db->transCommit()) {
                throw new \RuntimeException('Commit failed.');
            }
        } catch (\InvalidArgumentException $e) {
            $db->transRollback();
            return $this->reply(422, $e->getMessage());
        } catch (\Throwable $e) {
            $db->transRollback();
            log_message('error', 'Update product failed: ' . $e->getMessage());
            return $this->reply(500, 'Could not update product. Check server logs.');
        }

        session()->setFlashdata('success', 'Your changes have been saved.'); // tampil di halaman Listings

        return $this->reply(200, 'Product updated.', ['product_id' => $id]);
    }

    public function addImages(int $id)
    {
        $storeId = (new SellerProductModel())->approvedStoreId((int) session()->get('user_id'));
        if (!$storeId) {
            return $this->reply(403, 'An approved store is required.');
        }

        $db = db_connect();
        $paths = [];
        $started = false;
        try {
            if (!$db->transBegin()) {
                throw new \RuntimeException('Transaction unavailable.');
            }
            $started = true;
            // Kunci produk agar dua upload bersamaan tidak melewati batas 5 foto.
            $product = $db->query(
                'SELECT id FROM ' . $db->prefixTable('products') . ' WHERE id = ? AND store_id = ? AND deleted_at IS NULL FOR UPDATE',
                [$id, $storeId]
            )->getRowArray();
            if (!$product) {
                $db->transRollback();
                return $this->reply(404, 'Product not found.');
            }

            $current = $db->table('product_images')->where('product_id', $id)->countAllResults();
            $room = 5 - $current;
            $files = $this->request->getFileMultiple('images') ?? [];
            if ($room < 1) {
                throw new \InvalidArgumentException('This product already has 5 images.');
            }
            if (count($files) < 1 || count($files) > $room) {
                throw new \InvalidArgumentException("Upload 1 to {$room} image(s); a product can have at most 5.");
            }
            foreach ($files as $file) {
                $paths[] = $this->savePhoto($file);
            }

            $now = date('Y-m-d H:i:s');
            foreach ($paths as $path) {
                if (!$db->table('product_images')->insert([
                    'product_id' => $id, 'image_url' => $path, 'created_at' => $now,
                ])) {
                    throw new \RuntimeException('Image insert failed.');
                }
            }
            if (!$db->transStatus() || !$db->transCommit()) {
                throw new \RuntimeException('Commit failed.');
            }
        } catch (\Throwable $e) {
            if ($started) {
                $db->transRollback();
            }
            foreach ($paths as $path) {
                if (is_file(FCPATH . $path)) {
                    unlink(FCPATH . $path);
                }
            }
            if ($e instanceof \InvalidArgumentException) {
                return $this->reply(422, $e->getMessage(), ['images' => $this->photos($id)]);
            }
            log_message('error', 'Add images failed: ' . $e->getMessage());
            return $this->reply(500, 'Could not save images. Check server logs.');
        }

        return $this->reply(200, 'Images added.', [
            'product_id' => $id, 'total_images' => $current + count($paths), 'images' => $this->photos($id),
        ]);
    }

    public function deleteImage(int $id, int $imageId)
    {
        $storeId = (new SellerProductModel())->approvedStoreId((int) session()->get('user_id'));
        if (!$storeId) {
            return $this->reply(403, 'An approved store is required.');
        }

        $db = db_connect();
        try {
            if (!$db->transBegin()) {
                throw new \RuntimeException('Transaction unavailable.');
            }
            $product = $db->query(
                'SELECT id FROM ' . $db->prefixTable('products') . ' WHERE id = ? AND store_id = ? AND deleted_at IS NULL FOR UPDATE',
                [$id, $storeId]
            )->getRowArray();
            $image = $product ? $db->table('product_images')
                ->where('id', $imageId)->where('product_id', $id)->get()->getRowArray() : null;
            if (!$image) {
                $db->transRollback();
                return $this->reply(404, 'Image not found.', $product ? ['images' => $this->photos($id)] : []);
            }
            // K10: minimal 1 foto. Produk sudah dikunci, jadi dua hapus bersamaan tidak bisa menghabiskan foto.
            if ($db->table('product_images')->where('product_id', $id)->countAllResults() < 2) {
                $db->transRollback();
                return $this->reply(422, 'A listing needs at least 1 photo. Add another photo before removing this one.', ['images' => $this->photos($id)]);
            }
            if (!$db->table('product_images')->where('id', $imageId)->where('product_id', $id)->delete()) {
                throw new \RuntimeException('Image delete failed.');
            }
            if (!$db->transStatus() || !$db->transCommit()) {
                throw new \RuntimeException('Commit failed.');
            }
        } catch (\Throwable $e) {
            $db->transRollback();
            log_message('error', 'Delete image failed: ' . $e->getMessage());
            return $this->reply(500, 'Could not delete image. Check server logs.');
        }

        // File dihapus setelah commit: kalau gagal, baris sudah hilang dan file yatim hanya dicatat di log.
        $path = (string) $image['image_url'];
        $shared = $db->table('product_images')->where('image_url', $path)->countAllResults();
        if (str_starts_with($path, 'uploads/products/') && !str_contains($path, '..') && $shared === 0
            && is_file(FCPATH . $path) && !@unlink(FCPATH . $path)) {
            log_message('error', 'Image file not removed: ' . $path);
        }

        $left = $this->photos($id);
        return $this->reply(200, 'Image deleted.', ['product_id' => $id, 'total_images' => count($left), 'images' => $left]);
    }

    /** Foto produk saat ini, yang pertama foto utama. Panggil hanya setelah produk dipastikan milik toko ini. */
    private function photos(int $id): array
    {
        return db_connect()->table('product_images')->select('id, image_url')
            ->where('product_id', $id)->orderBy('id', 'ASC')->get()->getResultArray();
    }

    /** Aktifkan (is_active=1) atau sembunyikan (is_active=0) produk milik toko sendiri. */
    public function toggleActive(int $id)
    {
        $value = $this->request->getPost('is_active');
        if ($value !== '0' && $value !== '1') {
            return $this->reply(422, 'Send is_active as 0 or 1.');
        }

        return $this->changeStatus(
            $id,
            ['is_active' => (int) $value],
            $value === '1' ? 'Product activated.' : 'Product deactivated.',
            $value === '1' ? 'Your listing is active. Buyers can see it again.' : 'Your listing is inactive. Buyers can no longer see it.'
        );
    }

    /** Soft delete: baris dan file foto tetap ada supaya riwayat pesanan utuh. */
    public function delete(int $id)
    {
        return $this->changeStatus($id, ['deleted_at' => date('Y-m-d H:i:s')], 'Product deleted.', 'Your listing has been deleted.');
    }

    /** $flash tampil di halaman Listings setelah dimuat ulang. */
    private function changeStatus(int $id, array $change, string $message, string $flash)
    {
        $storeId = (new SellerProductModel())->approvedStoreId((int) session()->get('user_id'));
        if (!$storeId) {
            return $this->reply(403, 'An approved store is required.');
        }

        $db = db_connect();
        try {
            if (!$db->transBegin()) {
                throw new \RuntimeException('Transaction unavailable.');
            }
            // Produk toko lain dan produk yang sudah dihapus sama-sama dianggap tidak ada.
            $product = $db->query(
                'SELECT id FROM ' . $db->prefixTable('products')
                . ' WHERE id = ? AND store_id = ? AND deleted_at IS NULL FOR UPDATE',
                [$id, $storeId]
            )->getRowArray();
            if (!$product) {
                $db->transRollback();
                return $this->reply(404, 'Product not found.');
            }
            if (!$db->table('products')->where('id', $id)->where('store_id', $storeId)
                ->update($change + ['updated_at' => date('Y-m-d H:i:s')])) {
                throw new \RuntimeException('Product status update failed.');
            }
            if (!$db->transStatus() || !$db->transCommit()) {
                throw new \RuntimeException('Commit failed.');
            }
        } catch (\Throwable $e) {
            $db->transRollback();
            log_message('error', 'Change product status failed: ' . $e->getMessage());
            return $this->reply(500, 'Could not update product. Check server logs.');
        }

        session()->setFlashdata('success', $flash);

        return $this->reply(200, $message, ['product_id' => $id] + $change);
    }

    private function reply(int $status, string $message, array $data = [])
    {
        return $this->response->setStatusCode($status)->setJSON([
            'success' => $status === 200 || $status === 201, 'message' => $message, 'data' => $data,
            'csrfHash' => csrf_hash(), // token berganti setiap POST, termasuk saat ditolak
        ]);
    }

    private function savePhoto($file): string
    {
        if (!$file instanceof \CodeIgniter\HTTP\Files\UploadedFile ||
            !$file->isValid() || $file->hasMoved() || $file->getSize() > 2097152) {
            throw new \InvalidArgumentException('Each image must be valid and at most 2 MiB.');
        }
        $tmp = $file->getTempName();
        $info = @getimagesize($tmp);
        if (!$info || !in_array($info[2], [IMAGETYPE_JPEG, IMAGETYPE_PNG], true)
            || $info[0] > 3000 || $info[1] > 3000) {
            throw new \InvalidArgumentException('Use JPEG or PNG up to 3000 x 3000.');
        }
        $image = @imagecreatefromstring(file_get_contents($tmp));
        if (!$image) {
            throw new \InvalidArgumentException('Unreadable image.');
        }
        $dir = FCPATH . 'uploads/products/';
        if (!is_dir($dir) && !@mkdir($dir, 0755, true) && !is_dir($dir)) {
            throw new \RuntimeException('Upload folder unavailable.');
        }
        $png = $info[2] === IMAGETYPE_PNG;
        $path = 'uploads/products/' . bin2hex(random_bytes(16)) . ($png ? '.png' : '.jpg');
        $target = FCPATH . $path;
        try {
            imagesavealpha($image, true);
            $ok = $png ? imagepng($image, $target) : imagejpeg($image, $target, 90);
            if (!$ok || !is_file($target) || !filesize($target)) {
                throw new \RuntimeException('Image write failed.');
            }
        } catch (\Throwable $e) {
            if (is_file($target)) {
                unlink($target);
            }
            throw $e;
        }
        return $path;
    }
}
