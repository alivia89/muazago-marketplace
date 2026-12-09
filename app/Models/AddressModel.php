<?php

namespace App\Models;

use CodeIgniter\Model;

class AddressModel extends Model
{
    protected $table = 'addresses';
    protected $primaryKey = 'id';
    protected $useTimestamps = true;

    protected $allowedFields = [
        'user_id', 'label', 'recipient', 'phone', 'country',
        'street', 'unit', 'city', 'region', 'postal', 'is_default',
    ];

    /** kode => [nama negara, kode telepon, bendera] */
    public const COUNTRIES = [
        'ID' => ['Indonesia', '+62', '🇮🇩'],
        'MY' => ['Malaysia', '+60', '🇲🇾'],
        'SG' => ['Singapore', '+65', '🇸🇬'],
        'AU' => ['Australia', '+61', '🇦🇺'],
        'GB' => ['United Kingdom', '+44', '🇬🇧'],
        'US' => ['United States', '+1', '🇺🇸'],
    ];

    public function forUser(int $userId): array
    {
        return $this->where('user_id', $userId)
            ->orderBy('is_default', 'DESC')
            ->orderBy('id', 'DESC')
            ->findAll();
    }
}