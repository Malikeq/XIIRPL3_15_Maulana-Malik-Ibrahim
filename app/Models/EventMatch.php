<?php

namespace App\Models;

use Carbon\Carbon;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Support\Facades\Storage;

class EventMatch extends Model
{
    use HasFactory;

    protected $table = 'matches';

    protected $fillable = [
        'event_id',
        'home_team',
        'away_team',
        'match_date',
        'sales_start_date',
        'sales_end_date',
        'start_time',
        'end_time',
        'venue',
        'status',
        'description',
        'order',
        'home_team_image_path',
        'away_team_image_path',
    ];

    protected $casts = [
        'match_date' => 'date',
        'sales_start_date' => 'date',
        'sales_end_date' => 'date',
        'order' => 'integer',
    ];

    protected $appends = [
        'home_team_logo_url',
        'away_team_logo_url',
        'sales_start_date_formatted',
        'sales_end_date_formatted',
    ];

    /**
     * Default timezone for date/time operations.
     *
     * @var string
     */
    protected string $timezone = 'Asia/Jakarta';

    /**
     * Get the event that owns this match
     */
    public function event(): BelongsTo
    {
        return $this->belongsTo(Event::class);
    }

    /**
     * Get all transactions for this match
     */
    public function transactions(): HasMany
    {
        return $this->hasMany(Transaction::class, 'match_id');
    }

    /**
     * Get formatted date string
     */
    public function getFormattedDateAttribute(): string
    {
        $months = ['Jan', 'Feb', 'Mar', 'Apr', 'Mei', 'Jun', 'Jul', 'Agu', 'Sep', 'Okt', 'Nov', 'Des'];
        $matchDate = $this->getMatchDateCarbon();

        return $matchDate->format('d') . ' ' . $months[$matchDate->format('n') - 1] . ' ' . $matchDate->format('Y');
    }

    /**
     * Get formatted start time string
     */
    public function getFormattedStartTimeAttribute(): string
    {
        return $this->getStartTimeCarbon()->format('H:i') . ' WIB';
    }

    /**
     * Get formatted end time string
     */
    public function getFormattedEndTimeAttribute(): string
    {
        if ($this->end_time) {
            return $this->getEndTimeCarbon()->format('H:i') . ' WIB';
        }
        return '';
    }

    /**
     * Get formatted time range string
     */
    public function getFormattedTimeAttribute(): string
    {
        $start = $this->getStartTimeCarbon()->format('H:i');
        if ($this->end_time) {
            $end = $this->getEndTimeCarbon()->format('H:i');
            return $start . ' - ' . $end . ' WIB';
        }
        return $start . ' WIB';
    }

    public function getHomeTeamLogoUrlAttribute(): ?string
    {
        if (!$this->home_team_image_path) {
            return null;
        }

        // Get the storage URL
        $url = Storage::disk('public')->url($this->home_team_image_path);
        
        // Remove the base URL (http://localhost) to make it a relative path
        // This ensures it works regardless of the domain
        $url = parse_url($url, PHP_URL_PATH);
        
        // Ensure it starts with /
        if (!$url || strpos($url, '/') !== 0) {
            $url = '/' . ltrim($url ?? '', '/');
        }
        
        return $url;
    }

    public function getAwayTeamLogoUrlAttribute(): ?string
    {
        if (!$this->away_team_image_path) {
            return null;
        }

        // Get the storage URL
        $url = Storage::disk('public')->url($this->away_team_image_path);
        
        // Remove the base URL (http://localhost) to make it a relative path
        // This ensures it works regardless of the domain
        $url = parse_url($url, PHP_URL_PATH);
        
        // Ensure it starts with /
        if (!$url || strpos($url, '/') !== 0) {
            $url = '/' . ltrim($url ?? '', '/');
        }
        
        return $url;
    }

    /**
     * Check if ticket sales are currently active
     */
    public function isSalesActive(): bool
    {
        $now = Carbon::now($this->timezone);
        $salesStart = $this->getSalesStartDateTime();
        $salesEnd = $this->getSalesEndDateTime();
        
        // If sales_start_date is set, check if current date is after or equal to start date
        if ($salesStart && $now->lt($salesStart)) {
            return false; // Sales haven't started yet
        }
        
        // If sales_end_date is set, check if current date is before or equal to end date
        if ($salesEnd && $now->gt($salesEnd)) {
            return false; // Sales have ended
        }
        
        return true; // Sales are active (either no dates set, or within range)
    }

    /**
     * Get sales status message
     */
    public function getSalesStatusMessage(): ?string
    {
        $now = Carbon::now($this->timezone);
        $salesStart = $this->getSalesStartDateTime();
        $salesEnd = $this->getSalesEndDateTime();
        
        if ($salesStart && $now->lt($salesStart)) {
            return 'Penjualan tiket dimulai pada ' . $salesStart->format('H:i d-m-Y') . ' WIB';
        }
        
        if ($salesEnd && $now->gt($salesEnd)) {
            return 'Penjualan tiket telah berakhir pada ' . $salesEnd->format('H:i d-m-Y') . ' WIB';
        }
        
        return null; // Sales are active
    }

    /**
     * Formatted sales start date (with time).
     */
    public function getSalesStartDateFormattedAttribute(): ?string
    {
        $salesStart = $this->getSalesStartDateTime();

        return $salesStart ? $salesStart->format('H:i d-m-Y') . ' WIB' : null;
    }

    /**
     * Formatted sales end date (with time).
     */
    public function getSalesEndDateFormattedAttribute(): ?string
    {
        $salesEnd = $this->getSalesEndDateTime();

        return $salesEnd ? $salesEnd->format('H:i d-m-Y') . ' WIB' : null;
    }

    /**
     * Get match date as Carbon instance in timezone.
     */
    protected function getMatchDateCarbon(): Carbon
    {
        return Carbon::parse($this->match_date, $this->timezone)->startOfDay();
    }

    protected function getStartTimeCarbon(): Carbon
    {
        return Carbon::parse($this->start_time, $this->timezone);
    }

    protected function getEndTimeCarbon(): Carbon
    {
        $time = $this->end_time ?? $this->start_time ?? '00:00';

        return Carbon::parse($time, $this->timezone);
    }

    protected function getSalesStartDateTime(): ?Carbon
    {
        if (!$this->sales_start_date) {
            return null;
        }

        return Carbon::parse($this->sales_start_date, $this->timezone)->startOfDay();
    }

    protected function getSalesEndDateTime(): ?Carbon
    {
        if (!$this->sales_end_date) {
            return null;
        }

        return Carbon::parse($this->sales_end_date, $this->timezone)->endOfDay();
    }
}
