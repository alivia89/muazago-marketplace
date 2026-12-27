<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

/**
 * Add explicit product type and single-item stock fields.
 *
 * Legacy products remain NULL until their real inventory is reviewed.
 * New Seller Product Management code must always set product_type and stock.
 */
class AddProductInventoryTypes extends Migration
{
    public function up(): void
    {
        if (! $this->db->fieldExists('product_type', 'products')) {
            $this->forge->addColumn('products', [
                'product_type' => [
                    'type'       => 'VARCHAR',
                    'constraint' => 20,
                    'null'       => true,
                    'default'    => null,
                    'after'      => 'price',
                ],
            ]);
        }

        if (! $this->db->fieldExists('stock', 'products')) {
            $this->forge->addColumn('products', [
                'stock' => [
                    'type'       => 'INT',
                    'constraint' => 10,
                    'unsigned'   => true,
                    'null'       => true,
                    'default'    => null,
                    'after'      => 'product_type',
                ],
            ]);
        }

        if (! $this->db->fieldExists('show_sold_items', 'stores')) {
            $this->forge->addColumn('stores', [
                'show_sold_items' => [
                    'type'       => 'TINYINT',
                    'constraint' => 1,
                    'unsigned'   => true,
                    'default'    => 0,
                    'null'       => false,
                    'after'      => 'approval_status',
                ],
            ]);
        }
    }

    public function down(): void
    {
        if ($this->db->fieldExists('show_sold_items', 'stores')) {
            $this->forge->dropColumn('stores', 'show_sold_items');
        }

        if ($this->db->fieldExists('stock', 'products')) {
            $this->forge->dropColumn('products', 'stock');
        }

        if ($this->db->fieldExists('product_type', 'products')) {
            $this->forge->dropColumn('products', 'product_type');
        }
    }
}
