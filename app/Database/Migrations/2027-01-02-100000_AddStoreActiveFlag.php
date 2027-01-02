<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

/**
 * Tahap 6.4: tombol aktif atau nonaktif toko oleh admin (K5).
 *
 * Terpisah dari approval_status, supaya keputusan pengajuan tetap tercatat,
 * dan dari users.account_status, supaya pemiliknya tetap bisa berbelanja.
 * Toko lama otomatis aktif karena nilai bawaannya 1.
 */
class AddStoreActiveFlag extends Migration
{
    public function up(): void
    {
        if (! $this->db->fieldExists('is_active', 'stores')) {
            $this->forge->addColumn('stores', [
                'is_active' => [
                    'type'       => 'TINYINT',
                    'constraint' => 1,
                    'unsigned'   => true,
                    'null'       => false,
                    'default'    => 1,
                    'after'      => 'approval_status',
                ],
            ]);
        }
    }

    public function down(): void
    {
        // PERHATIAN: toko yang dinonaktifkan admin akan aktif lagi.
        if ($this->db->fieldExists('is_active', 'stores')) {
            $this->forge->dropColumn('stores', 'is_active');
        }
    }
}
