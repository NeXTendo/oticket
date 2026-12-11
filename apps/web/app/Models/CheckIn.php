<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class CheckIn extends Model
{
    use HasFactory;

    protected $fillable = [
        'ticket_id',
        'event_id',
        'organizer_id',
        'scanned_by',
        'event_staff_id',
        'staff_device_id',
        'ticket_code_scanned',
        'result',
        'result_reason',
        'scanned_at',
        'gate',
        'scanned_by_name',
        'ip_address',
    ];

    protected $casts = [
        'scanned_at' => 'datetime',
    ];

    public function ticket(): BelongsTo
    {
        return $this->belongsTo(Ticket::class);
    }

    public function event(): BelongsTo
    {
        return $this->belongsTo(Event::class);
    }

    public function organizer(): BelongsTo
    {
        return $this->belongsTo(Organizer::class);
    }

    public function scannedBy(): BelongsTo
    {
        return $this->belongsTo(User::class, 'scanned_by');
    }

    public function staff(): BelongsTo
    {
        return $this->belongsTo(EventStaff::class, 'event_staff_id');
    }

    public function device(): BelongsTo
    {
        return $this->belongsTo(StaffDevice::class, 'staff_device_id');
    }

    public function isSuccess(): bool
    {
        return $this->result === 'success';
    }

    public function isRejected(): bool
    {
        return $this->result === 'rejected';
    }

    public function isReversed(): bool
    {
        return $this->result === 'reversed';
    }
}
