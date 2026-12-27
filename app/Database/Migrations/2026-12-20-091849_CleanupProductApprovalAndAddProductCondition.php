<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

class CleanupProductApprovalAndAddProductCondition extends Migration
{
    public function up(): void
    {
        // 1. Tambahkan klasifikasi kondisi produk.
        if (! $this->db->fieldExists('product_condition', 'products')) {
            $this->forge->addColumn('products', [
                'product_condition' => [
                    'type'       => 'VARCHAR',
                    'constraint' => 20,
                    'null'       => true,
                    'default'    => null,
                    'after'      => 'product_type',
                ],
            ]);
        }

        // 2. Hapus index approval khusus produk.
        $index = $this->db->query(
            "SHOW INDEX FROM `products`
             WHERE `Key_name` = ?",
            ['idx_products_approval_status']
        )->getRowArray();

        if ($index) {
            $this->db->query(
                'DROP INDEX `idx_products_approval_status` ON `products`'
            );
        }

        // 3. Hapus kolom approval khusus produk.
        $columns = [
            'approval_status',
            'approved_by',
            'approved_at',
            'rejection_reason',
        ];

        foreach ($columns as $column) {
            if ($this->db->fieldExists($column, 'products')) {
                $this->forge->dropColumn('products', $column);
            }
        }

        // Tabel stores dan orders tidak diubah.
    }

    public function down(): void
    {
        // 1. Pulihkan struktur kolom approval produk.
        // Data approval lama tidak dapat dipulihkan dari migration ini.

        $columns = [
            'approval_status' => [
                'type'       => 'VARCHAR',
                'constraint' => 20,
                'null'       => false,
                'default'    => 'Pending',
            ],
            'approved_by' => [
                'type'       => 'INT',
                'constraint' => 10,
                'unsigned'   => true,
                'null'       => true,
            ],
            'approved_at' => [
                'type' => 'DATETIME',
                'null' => true,
            ],
            'rejection_reason' => [
                'type' => 'TEXT',
                'null' => true,
            ],
        ];

        foreach ($columns as $name => $definition) {
            if (! $this->db->fieldExists($name, 'products')) {
                $this->forge->addColumn('products', [
                    $name => $definition,
                ]);
            }
        }

        // 2. Pulihkan index jika belum tersedia.
        $index = $this->db->query(
            "SHOW INDEX FROM `products`
             WHERE `Key_name` = ?",
            ['idx_products_approval_status']
        )->getRowArray();

        if (! $index) {
            $this->db->query(
                'CREATE INDEX `idx_products_approval_status`
                 ON `products` (`approval_status`)'
            );
        }

        // 3. Hapus kolom kondisi jika rollback.
        if ($this->db->fieldExists('product_condition', 'products')) {
            $this->forge->dropColumn('products', 'product_condition');
        }
    }
}
