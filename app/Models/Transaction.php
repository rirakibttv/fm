<?php

namespace App\Models;

use Database\Factories\TransactionFactory;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Transaction extends Model
{
    /** @use HasFactory<TransactionFactory> */
    use HasFactory;

    protected $fillable = [
        'transaction_no',
        'type',
        'transaction_date',
        'customer_id',
        'bank_id',
        'general_information_id',
        'party_name',
        'truck_no',
        'memo_no',
        'order_no',
        'do_no',
        'description',
        'payment_method',
        'reference_number',
        'discount',
        'other_charges',
        'subtotal',
        'total_amount',
        'paid_amount',
        'balance_amount',
    ];

    protected function casts(): array
    {
        return [
            'transaction_date' => 'date',
            'discount' => 'decimal:2',
            'other_charges' => 'decimal:2',
            'subtotal' => 'decimal:2',
            'total_amount' => 'decimal:2',
            'paid_amount' => 'decimal:2',
            'balance_amount' => 'decimal:2',
        ];
    }

    public function customer(): BelongsTo
    {
        return $this->belongsTo(Customer::class);
    }

    public function bank(): BelongsTo
    {
        return $this->belongsTo(Bank::class);
    }

    public function generalInformation(): BelongsTo
    {
        return $this->belongsTo(GeneralInformation::class);
    }

    public function items(): HasMany
    {
        return $this->hasMany(TransactionItem::class);
    }
}
