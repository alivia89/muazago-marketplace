<?php

namespace App\Controllers\Admin;

use App\Controllers\BaseController;
use InvalidArgumentException;
use RuntimeException;
use Throwable;

/** Kategori produk: lihat, tambah, ganti nama, dan hapus kalau kosong (K6). */
class CategoryController extends BaseController
{
    private const MAX_NAME = 50;

    /** GET admin/categories */
    public function index()
    {
        // Produk yang dihapus seller ikut dihitung: barisnya masih ada untuk riwayat pesanan, jadi kategorinya tidak bisa dihapus
        $categories = db_connect()->table('categories c')
            ->select('c.id, c.name, COUNT(p.id) AS total, COUNT(p.deleted_at) AS deleted')
            ->join('products p', 'p.category_id = c.id', 'left')
            ->groupBy('c.id, c.name')
            ->orderBy('c.name')
            ->get()->getResultArray();

        return view('admin/categories/index', [
            'title'      => 'Categories',
            'categories' => $categories,
            'maxName'    => self::MAX_NAME,
        ]);
    }

    /** POST admin/categories */
    public function create()
    {
        return $this->save(null);
    }

    /** POST admin/categories/{id} */
    public function update(int $id)
    {
        return $this->save($id);
    }

    /** POST admin/categories/{id}/delete */
    public function delete(int $id)
    {
        $db = db_connect();
        $db->transBegin();

        try {
            $category = $db->query('SELECT name FROM categories WHERE id = ? FOR UPDATE', [$id])->getRowArray();

            if ($category === null) {
                $db->transRollback();

                return $this->reply(404, 'Category not found. Please reload the page.');
            }

            // Tanpa filter deleted_at, lihat index()
            $total = $db->table('products')->where('category_id', $id)->countAllResults();

            if ($total > 0) {
                $db->transRollback();

                return $this->reply(409, 'This category still has ' . $total . ($total === 1 ? ' product' : ' products') . ', including any deleted by sellers, so it cannot be deleted.');
            }

            if (! $db->table('categories')->where('id', $id)->delete() || ! $db->transStatus() || ! $db->transCommit()) {
                throw new RuntimeException('Category delete failed.');
            }
        } catch (Throwable $e) {
            return $this->failed($db, $e);
        }

        session()->setFlashdata('success', '"' . $category['name'] . '" has been deleted.');

        return $this->reply(200, 'Category deleted.');
    }

    /** $id null berarti tambah. */
    private function save(?int $id)
    {
        try {
            $name = $this->cleanName($this->request->getPost('name'));
        } catch (InvalidArgumentException $e) {
            return $this->reply(422, $e->getMessage());
        }

        $db = db_connect();
        $db->transBegin();

        try {
            // Nama tidak UNIQUE di database. Seluruh tabel dikunci supaya dua kiriman bersamaan tidak sama-sama lolos
            $names = array_column($db->query('SELECT id, name FROM categories ORDER BY id FOR UPDATE')->getResultArray(), 'name', 'id');

            if ($id !== null && ! isset($names[$id])) {
                $db->transRollback();

                return $this->reply(404, 'Category not found. Please reload the page.');
            }

            foreach ($names as $otherId => $other) {
                if ($otherId !== $id && $this->slug($other) === $this->slug($name)) {
                    $db->transRollback();

                    return $this->reply(422, mb_strtolower($other) === mb_strtolower($name)
                        ? 'This category already exists.'
                        : 'This name is too similar to "' . $other . '".');
                }
            }

            $now = date('Y-m-d H:i:s');
            $saved = $id === null
                ? $db->table('categories')->insert(['name' => $name, 'created_at' => $now, 'updated_at' => $now])
                : $db->table('categories')->where('id', $id)->update(['name' => $name, 'updated_at' => $now]);

            if (! $saved || ! $db->transStatus() || ! $db->transCommit()) {
                throw new RuntimeException('Category save failed.');
            }
        } catch (Throwable $e) {
            return $this->failed($db, $e);
        }

        session()->setFlashdata('success', $id === null ? '"' . $name . '" has been added.' : 'The category is now called "' . $name . '".');

        return $this->reply(200, 'Category saved.');
    }

    private function cleanName(mixed $name): string
    {
        // preg_replace mengembalikan null kalau isinya bukan UTF-8
        $name = is_string($name) ? trim((string) preg_replace('/\s+/u', ' ', $name)) : '';

        if ($name === '') {
            throw new InvalidArgumentException('Enter a category name.');
        }

        if (mb_strlen($name) > self::MAX_NAME) {
            throw new InvalidArgumentException('Keep the name under ' . self::MAX_NAME . ' characters.');
        }

        // Filter katalog memakai slug dari nama, jadi nama tanpa huruf atau angka biasa tidak bisa dipilih pembeli
        if (preg_match('/\p{C}/u', $name) || $this->slug($name) === '') {
            throw new InvalidArgumentException('Use letters (A to Z) or numbers in the name.');
        }

        return $name;
    }

    /** Harus sama dengan Home::slug(), StoreController::slug(), dan catalog/index.php. */
    private function slug(string $value): string
    {
        return trim((string) preg_replace('/[^a-z0-9]+/', '-', strtolower(trim($value))), '-');
    }

    private function failed($db, Throwable $e)
    {
        $db->transRollback();
        log_message('error', 'Category change failed: {message}', ['message' => $e->getMessage()]);

        return $this->reply(500, 'Could not save this change. Please try again.');
    }

    private function reply(int $status, string $message)
    {
        return $this->response->setStatusCode($status)->setJSON([
            'success'  => $status < 400,
            'message'  => $message,
            'csrfHash' => csrf_hash(),
        ]);
    }
}
