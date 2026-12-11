<?php

namespace App\Models;

use chillerlan\QRCode\QRCode;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Support\Str;

class Ticket extends Model
{
    use HasFactory;

    protected $fillable = [
        'ticket_code', 'order_item_id', 'event_id', 'ticket_type_id',
        'user_id', 'holder_name', 'pdf_path', 'status',
        'checked_in_at', 'checked_in_by',
    ];

    protected $casts = [
        'checked_in_at' => 'datetime',
    ];

    protected static function booted(): void
    {
        static::creating(function (Ticket $ticket) {
            $ticket->ticket_code ??= 'TKT-'.strtoupper(Str::random(8));
        });
    }

    public function orderItem(): BelongsTo
    {
        return $this->belongsTo(OrderItem::class);
    }

    public function event(): BelongsTo
    {
        return $this->belongsTo(Event::class);
    }

    public function ticketType(): BelongsTo
    {
        return $this->belongsTo(TicketType::class);
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function checkIns(): HasMany
    {
        return $this->hasMany(CheckIn::class);
    }

    public function isValid(): bool
    {
        return $this->status === 'valid';
    }

    /**
     * The payload encoded into the QR code. Kept short and signed so the
     * scanner can verify authenticity without a DB round trip first,
     * then confirm/consume it against the DB.
     */
    public function qrPayload(): string
    {
        return $this->ticket_code;
    }

    /**
     * Generate an inline Data URI (SVG) for this ticket's QR code.
     */
    public function qrCodeDataUri(): string
    {
        return (new QRCode)->render($this->qrPayload());
    }

    public function qrCodeSvgData(): string
    {
        $dataUri = $this->qrCodeDataUri();
        $prefix = 'data:image/svg+xml;base64,';

        if (! str_starts_with($dataUri, $prefix)) {
            throw new \RuntimeException('The ticket QR code was not generated as an SVG data URI.');
        }

        $svg = base64_decode(substr($dataUri, strlen($prefix)), true);

        if ($svg === false) {
            throw new \RuntimeException('The ticket QR code SVG could not be decoded.');
        }

        return $svg;
    }
}
