<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Publisher extends Model
{
    protected $fillable = [
        'user_id',
        'manager_id',
        'company_name',
        'phone_number',
        'gam_type',
        'sites',
        'network_id',
        'revenue_share',
        'status',
        'payment_method',
        'payment_wallet',
        'payment_added_at',
    ];

    protected function casts(): array
    {
        return [
            'sites' => 'array',
            'revenue_share' => 'decimal:2',
            'payment_added_at' => 'datetime',
        ];
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function manager(): BelongsTo
    {
        return $this->belongsTo(User::class, 'manager_id');
    }

    public function siteRecords(): HasMany
    {
        return $this->hasMany(PublisherSite::class);
    }

    public function earnings(): HasMany
    {
        return $this->hasMany(PublisherEarning::class);
    }
}
