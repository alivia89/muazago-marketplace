<?php

namespace App\Models;

use CodeIgniter\Database\BaseBuilder;

/** Data toko untuk halaman admin: Dashboard, Seller Applications, dan Seller Management. */
class AdminStoreModel
{
    /** Toko beserta pemiliknya. $q mencari di nama toko, URL, dan data pemilik. */
    public function stores(string $q = ''): BaseBuilder
    {
        $builder = db_connect()->table('stores s')
            ->select('s.id, s.store_name, s.store_username, s.country, s.description, s.approval_status, s.is_active, s.created_at, s.updated_at, s.approved_at')
            ->select('u.username, u.full_name, u.email, u.account_status')
            ->select('(SELECT COUNT(*) FROM products p WHERE p.store_id = s.id AND p.deleted_at IS NULL) AS total_listings', false)
            ->join('users u', 'u.id = s.user_id');

        if ($q !== '') {
            // like() tidak mengamankan %, _ dan !, lihat SellerProductModel::listForStore()
            $term = strtr($q, ['!' => '!!', '%' => '!%', '_' => '!_']);
            $builder->groupStart()
                ->like('s.store_name', $term)
                ->orLike('s.store_username', $term)
                ->orLike('u.username', $term)
                ->orLike('u.full_name', $term)
                ->orLike('u.email', $term)
                ->groupEnd();
        }

        return $builder;
    }

    /** Angka Dashboard. Satu baris stores = satu pengajuan. Produk terhapus tidak dihitung. */
    public function totals(): array
    {
        $db = db_connect();
        $row = $db->table('stores')
            ->select('COUNT(*) AS applications', false)
            ->select("SUM(approval_status = 'Pending') AS pending", false)
            ->select("SUM(approval_status = 'Approved') AS approved", false)
            ->select("SUM(approval_status = 'Approved' AND is_active = 1) AS active", false)
            ->get()->getRowArray();

        return array_map('intval', $row) + [
            'products' => $db->table('products')->where('deleted_at', null)->countAllResults(),
        ];
    }

    /** Keputusan admin untuk satu toko, terbaru di atas. */
    public function history(int $storeId): array
    {
        return db_connect()->table('approval_logs l')
            ->select('l.new_status, l.reason, l.created_at, u.username')
            ->join('users u', 'u.id = l.acted_by', 'left')
            ->where('l.entity_type', 'seller')
            ->where('l.entity_id', $storeId)
            ->orderBy('l.id', 'DESC')
            ->get()->getResultArray();
    }

    /** Kata pencarian dari ?q=, dibersihkan. */
    public static function searchTerm(mixed $q): string
    {
        return is_string($q) && mb_check_encoding($q, 'UTF-8') ? mb_substr(trim($q), 0, 150) : '';
    }
}
