<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Employee extends Model
{
    protected $fillable = [
        'legacy_id',
        'legacy_join_text',
        'code',
        'department_id',
        'name',
        'designation',
        'address',
        'joined_at',
        'salary',
        'mobile_number',
        'alternate_mobile',
        'opening_balance',
        'profile_photo_path',
        'facebook_url',
        'whatsapp_url',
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

    public function department(): BelongsTo
    {
        return $this->belongsTo(EmployeeDepartment::class, 'department_id');
    }
}
