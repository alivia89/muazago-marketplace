<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

/**
 * Tahap 6.8 (M17): riwayat keputusan admin tidak ikut hilang saat akun adminnya
 * dihapus. Aturan hapus approval_logs.acted_by diubah dari CASCADE ke RESTRICT,
 * jadi MySQL menolak penghapusan user yang masih tercatat di sana.
 *
 * Hanya aturan relasi yang berubah, tidak ada data atau kolom yang disentuh.
 */
class ProtectApprovalLogs extends Migration
{
    private const NAME = 'fk_approval_logs_actor';

    public function up(): void
    {
        $this->setDeleteRule('RESTRICT');
    }

    public function down(): void
    {
        // PERHATIAN: setelah rollback, hapus akun admin kembali menghapus riwayat keputusannya.
        $this->setDeleteRule('CASCADE');
    }

    /** Dicek dulu seperti di ProtectOrderHistoryForeignKeys, supaya migration yang terputus bisa dijalankan ulang. */
    private function setDeleteRule(string $rule): void
    {
        $current = $this->db->query(
            'SELECT DELETE_RULE FROM information_schema.REFERENTIAL_CONSTRAINTS
             WHERE CONSTRAINT_SCHEMA = DATABASE() AND TABLE_NAME = ? AND CONSTRAINT_NAME = ?',
            ['approval_logs', self::NAME]
        )->getRowArray();

        if ($current !== null && $current['DELETE_RULE'] === $rule) {
            return;
        }

        if ($current !== null) {
            $this->db->query('ALTER TABLE `approval_logs` DROP FOREIGN KEY `' . self::NAME . '`');
        }

        $this->db->query(
            'ALTER TABLE `approval_logs` ADD CONSTRAINT `' . self::NAME . "`
             FOREIGN KEY (`acted_by`) REFERENCES `users` (`id`)
             ON DELETE {$rule} ON UPDATE RESTRICT"
        );
    }
}
