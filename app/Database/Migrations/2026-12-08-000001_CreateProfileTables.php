<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

class CreateProfileTables extends Migration
{
    public function up()
    {
        // 1) users.full_name (hanya ditambah bila belum ada di database kamu)
        if (! $this->db->fieldExists('full_name', 'users')) {
            $this->forge->addColumn('users', [
                'full_name' => ['type' => 'VARCHAR', 'constraint' => 120, 'null' => true],
            ]);
        }

        // 2) payment_cards: HANYA metadata kartu. Nomor lengkap & CVV tidak pernah disimpan.
        $this->forge->addField([
            'id'          => ['type' => 'INT', 'constraint' => 10, 'unsigned' => true, 'auto_increment' => true],
            'user_id'     => ['type' => 'INT', 'constraint' => 10, 'unsigned' => true],
            'holder_name' => ['type' => 'VARCHAR', 'constraint' => 120],
            'brand'       => ['type' => 'VARCHAR', 'constraint' => 20],
            'last4'       => ['type' => 'CHAR', 'constraint' => 4],
            'exp_month'   => ['type' => 'TINYINT', 'constraint' => 2, 'unsigned' => true],
            'exp_year'    => ['type' => 'SMALLINT', 'constraint' => 4, 'unsigned' => true],
            'is_default'  => ['type' => 'TINYINT', 'constraint' => 1, 'default' => 0],
            'created_at'  => ['type' => 'DATETIME', 'null' => true],
            'updated_at'  => ['type' => 'DATETIME', 'null' => true],
        ]);
        $this->forge->addKey('id', true);
        $this->forge->addKey('user_id');
        $this->forge->createTable('payment_cards', true);
    }

    public function down()
    {
        $this->forge->dropTable('payment_cards', true);

        if ($this->db->fieldExists('full_name', 'users')) {
            $this->forge->dropColumn('users', 'full_name');
        }
    }
}
