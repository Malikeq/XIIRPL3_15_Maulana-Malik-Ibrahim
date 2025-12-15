<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class TicketCategory extends Model
{
    use HasFactory;

    protected $fillable = [
        'event_id',
        'name',
        'price',
        'capacity',
        'max_purchase_per_user',
        'description',
    ];

    protected $casts = [
        'price' => 'decimal:2',
        'capacity' => 'integer',
        'max_purchase_per_user' => 'integer',
    ];

    /**
     * Get the event that owns this ticket category
     */
    public function event(): BelongsTo
    {
        return $this->belongsTo(Event::class);
    }

    /**
     * Get all tickets for this category
     */
    public function tickets(): HasMany
    {
        return $this->hasMany(Ticket::class);
    }

    /**
     * Get sold tickets count
     */
    public function getSoldCountAttribute(): int
    {
        return $this->tickets()->whereIn('status', ['sold', 'used'])->count();
    }

    /**
     * Get available tickets count
     */
    public function getAvailableCountAttribute(): int
    {
        return $this->capacity - $this->sold_count;
    }

    /**
     * Get formatted price
     */
    public function getFormattedPriceAttribute(): string
    {
        return 'Rp ' . number_format($this->price, 0, ',', '.');
    }
}

