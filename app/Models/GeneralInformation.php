<?php

namespace App\Models;

use Database\Factories\GeneralInformationFactory;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class GeneralInformation extends Model
{
    /** @use HasFactory<GeneralInformationFactory> */
    use HasFactory;

    protected $table = 'general_information';

    protected $fillable = [
        'legacy_orid',
        'code',
        'main_expense',
        'sub_expense',
        'address',
        'account_name',
        'source_created_at',
        'bind_product',
        'mobile',
        'type',
        'is_active',
    ];

    protected function casts(): array
    {
        return [
            'source_created_at' => 'date',
            'is_active' => 'boolean',
        ];
    }
}
