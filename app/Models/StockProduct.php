<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class StockProduct extends Model
{
    protected $fillable = [
        'name',
        'category',
        'unit',
        'stock_qty',
        'min_stock',
        'buy_price',
        'sell_price',
    ];

    protected function casts(): array
    {
        return [
            'stock_qty' => 'integer',
            'min_stock' => 'integer',
            'buy_price' => 'float',
            'sell_price' => 'float',
        ];
    }

    public function logs(): HasMany
    {
        return $this->hasMany(StockLog::class, 'product_id');
    }
}
