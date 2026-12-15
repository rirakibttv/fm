<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Driver extends Model
{
    protected $fillable = [
        'code',
        'name',
        'vehicle_number',
        'address',
        'joined_at',
        'salary',
        'mobile_number',
        'alternate_mobile',
        'opening_balance',
        'is_active',
    ];

    protected function casts(): array
    {
        return [
            'joined_at' => 'date',
            'salary' => 'decimal:2',
            'opening_balance' => 'decimal:2',
            'is_active' => 'boolean',
        ];
    }
}
