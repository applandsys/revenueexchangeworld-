<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class PublisherEarning extends Model
{
    protected $fillable = [
        'publisher_id',
        'month',
        'total_earned',
        'total_paid',
        'adjustments',
    ];

    protected function casts(): array
    {
        return [
            'month' => 'date',
            'total_earned' => 'decimal:2',
            'total_paid' => 'decimal:2',
            'adjustments' => 'decimal:2',
        ];
    }

    public function publisher(): BelongsTo
    {
        return $this->belongsTo(Publisher::class);
    }

    public function getBalanceAttribute(): float
    {
        return (float) $this->total_earned + (float) $this->adjustments - (float) $this->total_paid;
    }
}
