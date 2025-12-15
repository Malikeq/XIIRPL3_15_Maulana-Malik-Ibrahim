<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Transaction extends Model
{
    use HasFactory;

    protected $fillable = [
        'user_id',
        'match_id',
        'transaction_code',
        'total_amount',
        'payment_method',
        'status',
        'midtrans_order_id',
        'midtrans_transaction_id',
        'midtrans_payment_type',
        'midtrans_va_number',
        'midtrans_expiry_time',
        'midtrans_redirect_url',
        'midtrans_callback_data',
        'notes',
        'paid_at',
        'expired_at',
    ];

    protected $casts = [
        'total_amount' => 'decimal:2',
        'midtrans_expiry_time' => 'datetime',
        'paid_at' => 'datetime',
        'expired_at' => 'datetime',
        'midtrans_callback_data' => 'array',
    ];

    /**
     * Get the user that owns the transaction
     */
    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    /**
     * Get the match associated with the transaction
     */
    public function match(): BelongsTo
    {
        return $this->belongsTo(EventMatch::class, 'match_id');
    }

    /**
     * Get all tickets for this transaction
     */
    public function tickets(): HasMany
    {
        return $this->hasMany(Ticket::class);
    }

    /**
     * Generate unique transaction code
     */
    public static function generateTransactionCode(): string
    {
        do {
            $code = 'FT-' . date('Ymd') . '-' . strtoupper(substr(uniqid(), -6));
        } while (self::where('transaction_code', $code)->exists());

        return $code;
    }
}

