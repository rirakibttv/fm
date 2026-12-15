<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Customer extends Model
{
    protected $fillable = [
        'legacy_id',
        'legacy_code',
        'code',
        'name',
        'organization',
        'address',
        'marketing_officer',
        'mobile_number',
        'alternate_mobile',
        'type',
        'opening_balance',
        'is_active',
    ];

    protected function casts(): array
    {
        return [
            'opening_balance' => 'decimal:2',
            'is_active' => 'boolean',
        ];
    }
}
