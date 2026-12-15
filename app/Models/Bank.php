<?php

namespace App\Models;

use Database\Factories\BankFactory;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Bank extends Model
{
    /** @use HasFactory<BankFactory> */
    use HasFactory;

    protected $fillable = [
        'legacy_row_key',
        'legacy_orid',
        'bank_name',
        'account_number',
        'routing_number',
        'account_name',
        'mobile_number',
        'is_active',
        'address',
        'type',
        'opening_balance',
    ];

    protected function casts(): array
    {
        return [
            'legacy_orid' => 'integer',
            'opening_balance' => 'decimal:2',
            'is_active' => 'boolean',
        ];
    }
}
