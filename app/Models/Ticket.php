<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use SimpleSoftwareIO\QrCode\Facades\QrCode;
use Illuminate\Support\Facades\Storage;

class Ticket extends Model
{
    use HasFactory;

    protected $fillable = [
        'transaction_id',
        'ticket_category_id',
        'ticket_code',
        'qr_code',
        'seat_number',
        'gate',
        'price',
        'status',
        'scanned_at',
        'scanned_by',
        'used_at',
    ];

    protected $casts = [
        'price' => 'decimal:2',
        'scanned_at' => 'datetime',
        'used_at' => 'datetime',
    ];

    protected $appends = [
        'qr_code_url',
        'qr_code_inline',
    ];

    /**
     * Get the transaction that owns the ticket
     */
    public function transaction(): BelongsTo
    {
        return $this->belongsTo(Transaction::class);
    }

    /**
     * Get the ticket category
     */
    public function ticketCategory(): BelongsTo
    {
        return $this->belongsTo(TicketCategory::class);
    }

    /**
     * Get the user who scanned the ticket
     */
    public function scanner(): BelongsTo
    {
        return $this->belongsTo(User::class, 'scanned_by');
    }

    /**
     * Get the event through ticket category
     */
    public function getEventAttribute()
    {
        return $this->ticketCategory->event;
    }

    /**
     * Generate unique ticket code
     */
    public static function generateTicketCode($eventId, $categoryId): string
    {
        do {
            $code = 'TKT-' . $eventId . '-' . $categoryId . '-' . strtoupper(substr(uniqid(), -8));
        } while (self::where('ticket_code', $code)->exists());

        return $code;
    }

    /**
     * Generate QR Code for ticket
     */
    public function generateQrCode(): string
    {
        $this->loadMissing([
            'transaction.user',
            'transaction.match',
            'ticketCategory.event',
        ]);

        $match = $this->transaction->match;
        $event = $this->ticketCategory->event;
        $user = $this->transaction->user;

        $matchName = $match
            ? ($match->home_team . ' vs ' . $match->away_team)
            : optional($event)->name;

        $qrPayload = [
            'status' => $this->status,
            'ticket_code' => $this->ticket_code,
            'ticket_owner' => optional($user)->name,
            'event' => optional($event)->name,
            'match' => $matchName,
            'gate' => $this->gate ?? 'North Gate A',
            'transaction_code' => optional($this->transaction)->transaction_code,
        ];

        $qrData = json_encode($qrPayload, JSON_UNESCAPED_UNICODE);

        // Generate QR code as SVG
        $qrCode = QrCode::size(300)
            ->format('svg')
            ->generate($qrData);

        // Save QR code to storage
        $filename = 'qrcodes/' . $this->ticket_code . '.svg';
        Storage::disk('public')->put($filename, $qrCode);

        $this->qr_code = $filename;
        $this->save();

        return $filename;
    }

    /**
     * Get QR code URL
     */
    public function getQrCodeUrlAttribute(): ?string
    {
        if (!$this->qr_code) {
            return null;
        }

        $url = Storage::disk('public')->url($this->qr_code);
        $path = parse_url($url, PHP_URL_PATH);
        return $path ? '/' . ltrim($path, '/') : $url;
    }

    public function getQrCodeInlineAttribute(): ?string
    {
        if (!$this->qr_code) {
            return null;
        }

        try {
            if (!Storage::disk('public')->exists($this->qr_code)) {
                return null;
            }

            $contents = Storage::disk('public')->get($this->qr_code);
            $base64 = base64_encode($contents);

            return 'data:image/svg+xml;base64,' . $base64;
        } catch (\Exception $e) {
            \Log::warning('Unable to load QR code for ticket ' . $this->id . ': ' . $e->getMessage());
            return null;
        }
    }
}

