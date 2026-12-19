<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

class AddApprovalWorkflow extends Migration
{
    public function up(): void
    {
        /*
         * 1. SELLER APPROVAL
         *
         * Status toko yang sudah ada akan di-backfill
         * menjadi Approved.
         */

        if (!$this->db->fieldExists('approval_status', 'stores')) {
            $this->forge->addColumn('stores', [
                'approval_status' => [
                    'type'       => 'VARCHAR',
                    'constraint' => 20,
                    'default'    => 'Pending',
                    'null'       => false,
                ],
            ]);
        }

        if (!$this->db->fieldExists('approved_by', 'stores')) {
            $this->forge->addColumn('stores', [
                'approved_by' => [
                    'type'     => 'INT',
                    'constraint' => 10,
                    'unsigned' => true,
                    'null'     => true,
                ],
            ]);
        }

        if (!$this->db->fieldExists('approved_at', 'stores')) {
            $this->forge->addColumn('stores', [
                'approved_at' => [
                    'type' => 'DATETIME',
                    'null' => true,
                ],
            ]);
        }

        if (!$this->db->fieldExists('rejection_reason', 'stores')) {
            $this->forge->addColumn('stores', [
                'rejection_reason' => [
                    'type' => 'TEXT',
                    'null' => true,
                ],
            ]);
        }

        /*
         * 2. PRODUCT APPROVAL
         */

        if (!$this->db->fieldExists('approval_status', 'products')) {
            $this->forge->addColumn('products', [
                'approval_status' => [
                    'type'       => 'VARCHAR',
                    'constraint' => 20,
                    'default'    => 'Pending',
                    'null'       => false,
                ],
            ]);
        }

        if (!$this->db->fieldExists('approved_by', 'products')) {
            $this->forge->addColumn('products', [
                'approved_by' => [
                    'type'     => 'INT',
                    'constraint' => 10,
                    'unsigned' => true,
                    'null'     => true,
                ],
            ]);
        }

        if (!$this->db->fieldExists('approved_at', 'products')) {
            $this->forge->addColumn('products', [
                'approved_at' => [
                    'type' => 'DATETIME',
                    'null' => true,
                ],
            ]);
        }

        if (!$this->db->fieldExists('rejection_reason', 'products')) {
            $this->forge->addColumn('products', [
                'rejection_reason' => [
                    'type' => 'TEXT',
                    'null' => true,
                ],
            ]);
        }

        /*
         * 3. BACKFILL DATA LAMA
         *
         * Semua toko dan produk yang sudah ada
         * dianggap telah disetujui.
         */

        $this->db->table('stores')
            ->set('approval_status', 'Approved')
            ->where('approval_status', 'Pending')
            ->update();

        $this->db->table('products')
            ->set('approval_status', 'Approved')
            ->where('approval_status', 'Pending')
            ->update();

        /*
         * 4. INDEX APPROVAL
         */

        
        // 3. APPROVAL INDEXES

        // Check existing stores index using MySQL SHOW INDEX.
        $storeIndex = $this->db->query(
            'SHOW INDEX FROM `stores` WHERE Key_name = ?',
            ['idx_stores_approval_status']
        )->getRowArray();

        if ($storeIndex === null) {
            $this->db->query(
                'ALTER TABLE `stores`
                ADD INDEX `idx_stores_approval_status`
                (`approval_status`)'
            );
        }

        // Check existing products index.
        $productIndex = $this->db->query(
            'SHOW INDEX FROM `products` WHERE Key_name = ?',
            ['idx_products_approval_status']
        )->getRowArray();

        if ($productIndex === null) {
            $this->db->query(
                'ALTER TABLE `products`
                ADD INDEX `idx_products_approval_status`
                (`approval_status`)'
            );
        }


        /*
         * 5. APPROVAL AUDIT LOG
         *
         * Mencatat keputusan Admin.
         */

        if (!$this->db->tableExists('approval_logs')) {
            $this->forge->addField([
                'id' => [
                    'type'           => 'BIGINT',
                    'constraint'     => 20,
                    'unsigned'       => true,
                    'auto_increment' => true,
                ],

                'entity_type' => [
                    'type'       => 'VARCHAR',
                    'constraint' => 20,
                    'null'       => false,
                ],

                'entity_id' => [
                    'type'     => 'INT',
                    'constraint' => 10,
                    'unsigned' => true,
                    'null'     => false,
                ],

                'action' => [
                    'type'       => 'VARCHAR',
                    'constraint' => 20,
                    'null'       => false,
                ],

                'previous_status' => [
                    'type'       => 'VARCHAR',
                    'constraint' => 20,
                    'null'       => true,
                ],

                'new_status' => [
                    'type'       => 'VARCHAR',
                    'constraint' => 20,
                    'null'       => false,
                ],

                'reason' => [
                    'type' => 'TEXT',
                    'null' => true,
                ],

                'acted_by' => [
                    'type'     => 'INT',
                    'constraint' => 10,
                    'unsigned' => true,
                    'null'     => false,
                ],

                'created_at' => [
                    'type' => 'DATETIME',
                    'null' => false,
                ],
            ]);

            $this->forge->addKey('id', true);

            $this->forge->addKey(
                ['entity_type', 'entity_id'],
                false,
                false,
                'idx_approval_logs_entity'
            );

            $this->forge->addKey(
                'acted_by',
                false,
                false,
                'idx_approval_logs_actor'
            );

            $this->forge->addForeignKey(
                'acted_by',
                'users',
                'id',
                'RESTRICT',
                'CASCADE',
                'fk_approval_logs_actor'
            );

            $this->forge->createTable('approval_logs', true);
        }
    }

    public function down(): void
    {
        /*
         * Hapus audit log terlebih dahulu.
         */

        if ($this->db->tableExists('approval_logs')) {
            $this->forge->dropTable('approval_logs', true);
        }

        /*
         * Hapus kolom Product Approval.
         */

        $productColumns = [
            'rejection_reason',
            'approved_at',
            'approved_by',
            'approval_status',
        ];

        foreach ($productColumns as $column) {
            if ($this->db->fieldExists($column, 'products')) {
                $this->forge->dropColumn('products', $column);
            }
        }

        /*
         * Hapus kolom Seller Approval.
         */

        $storeColumns = [
            'rejection_reason',
            'approved_at',
            'approved_by',
            'approval_status',
        ];

        foreach ($storeColumns as $column) {
            if ($this->db->fieldExists($column, 'stores')) {
                $this->forge->dropColumn('stores', $column);
            }
        }
    }
}
