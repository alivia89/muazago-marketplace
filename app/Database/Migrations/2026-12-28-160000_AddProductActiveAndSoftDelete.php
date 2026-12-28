<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

/**
 * Tahap 3B.3E: status aktif/nonaktif dan soft delete produk.
 *
 * Produk tidak pernah dihapus dari tabel, karena order_items.product_id
 * memakai ON DELETE CASCADE dan riwayat pesanan akan ikut hilang.
 */
class AddProductActiveAndSoftDelete extends Migration
{
    public function up(): void
    {
        // 1 = aktif, 0 = disembunyikan seller. Produk lama otomatis aktif.
        if (! $this->db->fieldExists('is_active', 'products')) {
            $this->forge->addColumn('products', [
                'is_active' => [
                    'type'       => 'TINYINT',
                    'constraint' => 1,
                    'unsigned'   => true,
                    'null'       => false,
                    'default'    => 1,
                    'after'      => 'stock',
                ],
            ]);
        }

        // Terisi = sudah dihapus seller.
        if (! $this->db->fieldExists('deleted_at', 'products')) {
            $this->forge->addColumn('products', [
                'deleted_at' => [
                    'type'    => 'DATETIME',
                    'null'    => true,
                    'default' => null,
                ],
            ]);
        }
    }

    public function down(): void
    {
        // PERHATIAN: rollback membuang tanda hapus, sehingga produk yang
        // sudah dihapus seller akan muncul lagi di katalog.
        foreach (['deleted_at', 'is_active'] as $column) {
            if ($this->db->fieldExists($column, 'products')) {
                $this->forge->dropColumn('products', $column);
            }
        }
    }
}
