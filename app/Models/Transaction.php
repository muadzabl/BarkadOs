<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Transaction extends Model
{
    protected $fillable = [
        'transaction_code',
        'subtotal',
        'discount_amount',
        'total_amount',
        'payment_method',
        'notes',
        'cashier_id',
    ];

    protected function casts(): array
    {
        return [
            'subtotal' => 'float',
            'discount_amount' => 'float',
            'total_amount' => 'float',
        ];
    }

    public function cashier(): BelongsTo
    {
        return $this->belongsTo(User::class, 'cashier_id');
    }

    public function details(): HasMany
    {
        return $this->hasMany(TransactionDetail::class, 'transaction_id');
    }

    /**
     * Generate nomor resi unik format RESI-XXXXXX.
     */
    public static function generateUniqueCode(): string
    {
        do {
            $code = 'RESI-' . random_int(100000, 999999);
        } while (self::where('transaction_code', $code)->exists());

        return $code;
    }
}
