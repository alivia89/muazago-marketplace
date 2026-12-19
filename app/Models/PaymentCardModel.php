<?php

namespace App\Models;

use CodeIgniter\Model;

class PaymentCardModel extends Model
{
    public const MAX_CARDS = 5;
    public const BRANDS = ['Visa', 'Mastercard', 'Amex', 'JCB'];

    protected $table = 'payment_cards';
    protected $primaryKey = 'id';
    protected $useTimestamps = true;

    protected $allowedFields = [
        'user_id', 'holder_name', 'brand', 'last4', 'exp_month', 'exp_year', 'is_default',
    ];

    public function forUser(int $userId): array
    {
        return $this->where('user_id', $userId)
            ->orderBy('is_default', 'DESC')
            ->orderBy('id', 'DESC')
            ->findAll();
    }

    /** Algoritma Luhn untuk memvalidasi nomor kartu (digit saja). */
    public static function luhn(string $number): bool
    {
        $sum = 0;
        $alt = false;

        for ($i = strlen($number) - 1; $i >= 0; $i--) {
            $n = (int) $number[$i];
            if ($alt) {
                $n *= 2;
                if ($n > 9) {
                    $n -= 9;
                }
            }
            $sum += $n;
            $alt = ! $alt;
        }

        return $sum % 10 === 0;
    }

    /** Deteksi merek dari prefix nomor kartu. */
    public static function brand(string $number): string
    {
        if (preg_match('/^4/', $number)) {
            return 'Visa';
        }
        if (preg_match('/^(5[1-5]|222[1-9]|22[3-9]|2[3-6]|27[01]|2720)/', $number)) {
            return 'Mastercard';
        }
        if (preg_match('/^3[47]/', $number)) {
            return 'Amex';
        }
        if (preg_match('/^35(2[89]|[3-8])/', $number)) {
            return 'JCB';
        }

        return 'Card';
    }
}