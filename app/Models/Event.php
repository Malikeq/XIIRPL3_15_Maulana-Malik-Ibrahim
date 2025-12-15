<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Support\Facades\Storage;

class Event extends Model
{
    use HasFactory;

    protected $fillable = [
        'name',
        'date',
        'end_date',
        'time',
        'location',
        'format',
        'status',
        'description',
        'image_path',
        'created_by',
    ];

    protected $casts = [
        'date' => 'date',
        'end_date' => 'date',
    ];

    protected $appends = [
        'image_url',
    ];

    /**
     * Get the user who created this event
     */
    public function creator(): BelongsTo
    {
        return $this->belongsTo(User::class, 'created_by');
    }

    /**
     * Get all ticket categories for this event
     */
    public function ticketCategories(): HasMany
    {
        return $this->hasMany(TicketCategory::class);
    }

    /**
     * Get all matches for this event
     */
    public function matches(): HasMany
    {
        return $this->hasMany(EventMatch::class)->orderBy('order', 'asc')->orderBy('match_date', 'asc')->orderBy('start_time', 'asc');
    }

    /**
     * Staff (users with role 'petugas') assigned to this event
     */
    public function staff(): BelongsToMany
    {
        return $this->belongsToMany(User::class, 'event_staff', 'event_id', 'user_id')
            ->where('role', 'petugas')
            ->withTimestamps();
    }

    /**
     * Get formatted date string
     */
    public function getFormattedDateAttribute(): string
    {
        $months = ['Jan', 'Feb', 'Mar', 'Apr', 'Mei', 'Jun', 'Jul', 'Agu', 'Sep', 'Okt', 'Nov', 'Des'];
        return $this->date->format('d') . ' ' . $months[$this->date->format('n') - 1] . ' ' . $this->date->format('Y');
    }

    /**
     * Get formatted time string
     */
    public function getFormattedTimeAttribute(): string
    {
        return \Carbon\Carbon::parse($this->time)->format('H:i') . ' WIB';
    }

    /**
     * Get image url attribute
     */
    public function getImageUrlAttribute(): ?string
    {
        if (!$this->image_path) {
            return null;
        }

        // Generate storage URL then normalize to a relative path for consistent frontend rendering
        $url = Storage::disk('public')->url($this->image_path);
        $path = parse_url($url, PHP_URL_PATH);
        if (!$path) {
            $path = $url;
        }
        if (strpos($path, '/') !== 0) {
            $path = '/' . ltrim($path, '/');
        }
        return $path;
    }

    /**
     * Get total tickets sold for this event
     */
    public function getTicketsSoldAttribute(): int
    {
        return $this->ticketCategories()
            ->withCount(['tickets as sold_count' => function ($query) {
                $query->whereIn('status', ['sold', 'used']);
            }])
            ->get()
            ->sum('sold_count');
    }

    /**
     * Get total capacity for this event
     */
    public function getTotalCapacityAttribute(): int
    {
        return $this->ticketCategories()->sum('capacity');
    }
}

