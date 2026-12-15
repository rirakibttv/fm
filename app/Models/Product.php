<?php

namespace App\Models;

use Database\Factories\ProductFactory;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Product extends Model
{
    /** @use HasFactory<ProductFactory> */
    use HasFactory;

    protected $fillable = [
        'legacy_row_key',
        'legacy_snid',
        'product_code',
        'barcode',
        'brand',
        'brand_info',
        'product_class',
        'sell_rate',
        'p_case',
        'unit',
        'sd_rate',
        'in_val',
        'vat',
        'is_active',
    ];

    protected function casts(): array
    {
        return [
            'legacy_snid' => 'integer',
            'sell_rate' => 'decimal:2',
            'p_case' => 'decimal:2',
            'sd_rate' => 'decimal:2',
            'in_val' => 'decimal:2',
            'vat' => 'decimal:2',
            'is_active' => 'boolean',
        ];
    }
}
