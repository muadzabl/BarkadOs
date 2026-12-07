<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Queue extends Model
{
    protected $table = 'queue';

    protected $fillable = [
        'queue_number',
        'customer_name',
        'barber_id',
        'service_id',
        'service_note',
        'status',
        'call_event_id',
    ];

    protected function casts(): array
    {
        return [
            'queue_number' => 'integer',
            'call_event_id' => 'integer',
        ];
    }

    public function barber(): BelongsTo
    {
        return $this->belongsTo(Barber::class, 'barber_id');
    }

    public function service(): BelongsTo
    {
        return $this->belongsTo(Service::class, 'service_id');
    }
}
