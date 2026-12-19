<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

/** Metode pembayaran yang "dihubungkan" pembeli di halaman profil (simulasi). */
class CreateLinkedPayments extends Migration
{
    public function up(): void
    {
        $this->forge->addField([
            'id'                => ['type' => 'INT', 'constraint' => 10, 'unsigned' => true, 'auto_increment' => true],
            'user_id'           => ['type' => 'INT', 'constraint' => 10, 'unsigned' => true],
            'payment_method_id' => ['type' => 'INT', 'constraint' => 10, 'unsigned' => true],
            'created_at'        => ['type' => 'DATETIME', 'null' => true],
        ]);
        $this->forge->addKey('id', true);
        $this->forge->addUniqueKey(['user_id', 'payment_method_id']);
        $this->forge->createTable('linked_payments', true);
    }

    public function down(): void
    {
        $this->forge->dropTable('linked_payments', true);
    }
}