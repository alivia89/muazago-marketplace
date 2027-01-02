<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

/**
 * Tahap 5.1: negara dan deskripsi toko untuk form pendaftaran seller (K2).
 *
 * Boleh NULL karena toko lama belum punya datanya. Wajib atau tidaknya
 * isian ini, dan panjang deskripsinya, divalidasi saat mendaftar.
 */
class AddStoreProfileFields extends Migration
{
    public function up(): void
    {
        // Berisi nama negara, sama seperti addresses.country.
        if (! $this->db->fieldExists('country', 'stores')) {
            $this->forge->addColumn('stores', [
                'country' => [
                    'type'       => 'VARCHAR',
                    'constraint' => 80,
                    'null'       => true,
                    'after'      => 'store_username',
                ],
            ]);
        }

        if (! $this->db->fieldExists('description', 'stores')) {
            $this->forge->addColumn('stores', [
                'description' => [
                    'type'  => 'TEXT',
                    'null'  => true,
                    'after' => 'country',
                ],
            ]);
        }
    }

    public function down(): void
    {
        // PERHATIAN: negara dan deskripsi yang sudah diisi ikut hilang.
        foreach (['description', 'country'] as $column) {
            if ($this->db->fieldExists($column, 'stores')) {
                $this->forge->dropColumn('stores', $column);
            }
        }
    }
}
