<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

/**
 * Mencegah riwayat pesanan ikut hilang saat kategori, produk, ukuran,
 * toko, atau user dihapus. Aturan hapus diubah dari CASCADE ke RESTRICT,
 * jadi MySQL menolak penghapusan selama barisnya masih dipakai.
 *
 * Hanya aturan relasi yang berubah, tidak ada data atau kolom yang disentuh.
 */
class ProtectOrderHistoryForeignKeys extends Migration
{
    // [tabel, kolom, tabel induk, nama relasi, ON UPDATE (dibiarkan seperti semula)]
    private const RELATIONS = [
        ['products', 'category_id', 'categories', 'products_category_id_foreign', 'RESTRICT'],
        ['order_items', 'product_id', 'products', 'order_items_product_id_foreign', 'RESTRICT'],
        ['order_items', 'variant_id', 'product_variants', 'order_items_variant_id_foreign', 'SET NULL'],
        ['products', 'store_id', 'stores', 'products_store_id_foreign', 'CASCADE'],
        ['orders', 'store_id', 'stores', 'orders_store_id_foreign', 'RESTRICT'],
        ['orders', 'buyer_id', 'users', 'orders_buyer_id_foreign', 'RESTRICT'],
        ['stores', 'user_id', 'users', 'stores_user_id_foreign', 'CASCADE'],
    ];

    public function up(): void
    {
        $this->setDeleteRule('RESTRICT');
    }

    public function down(): void
    {
        // PERHATIAN: setelah rollback, hapus kategori kembali menghancurkan
        // riwayat pesanan.
        $this->setDeleteRule('CASCADE');
    }

    /**
     * SQL ditulis langsung karena forge tidak bisa mengubah relasi yang
     * sudah ada. MySQL juga tidak bisa me-rollback ALTER TABLE, jadi tiap
     * relasi dicek dulu supaya migration yang terputus bisa dijalankan ulang.
     */
    private function setDeleteRule(string $rule): void
    {
        foreach (self::RELATIONS as [$table, $column, $parent, $name, $onUpdate]) {
            $current = $this->db->query(
                'SELECT DELETE_RULE FROM information_schema.REFERENTIAL_CONSTRAINTS
                 WHERE CONSTRAINT_SCHEMA = DATABASE() AND TABLE_NAME = ? AND CONSTRAINT_NAME = ?',
                [$table, $name]
            )->getRowArray();

            if ($current !== null && $current['DELETE_RULE'] === $rule) {
                continue;
            }

            if ($current !== null) {
                $this->db->query("ALTER TABLE `{$table}` DROP FOREIGN KEY `{$name}`");
            }

            $this->db->query(
                "ALTER TABLE `{$table}` ADD CONSTRAINT `{$name}`
                 FOREIGN KEY (`{$column}`) REFERENCES `{$parent}` (`id`)
                 ON DELETE {$rule} ON UPDATE {$onUpdate}"
            );
        }
    }
}
