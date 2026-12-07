<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Service extends Model
{
    protected $fillable = [
        'name',
        'price',
        'default_commission',
        'is_active',
    ];

    protected function casts(): array
    {
        return [
            'price' => 'float',
            'default_commission' => 'float',
            'is_active' => 'integer',
        ];
    }

    public function transactionDetails(): HasMany
    {
        return $this->hasMany(TransactionDetail::class, 'service_id');
    }

    public function queues(): HasMany
    {
        return $this->hasMany(Queue::class, 'service_id');
    }
}
