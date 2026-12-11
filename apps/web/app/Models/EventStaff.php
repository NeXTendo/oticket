<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class EventStaff extends Model
{
    use HasFactory;

    protected $table = 'event_staff';

    protected $fillable = [
        'event_id',
        'organizer_id',
        'staff_code',
        'name',
        'email',
        'access_pin',
        'role',
        'zone',
        'status',
        'max_active_devices',
        'valid_from',
        'valid_until',
        'scans_count',
        'last_active_at',
    ];

    protected $casts = [
        'valid_from' => 'datetime',
        'valid_until' => 'datetime',
        'last_active_at' => 'datetime',
        'max_active_devices' => 'integer',
        'scans_count' => 'integer',
    ];

    protected $hidden = [
        'access_pin',
    ];

    public function event(): BelongsTo
    {
        return $this->belongsTo(Event::class);
    }

    public function organizer(): BelongsTo
    {
        return $this->belongsTo(Organizer::class);
    }

    public function devices(): HasMany
    {
        return $this->hasMany(StaffDevice::class, 'event_staff_id');
    }

    public function activeDevices(): HasMany
    {
        return $this->hasMany(StaffDevice::class, 'event_staff_id')->where('status', 'active');
    }

    public function checkIns(): HasMany
    {
        return $this->hasMany(CheckIn::class, 'event_staff_id');
    }

    public function isValidNow(): bool
    {
        if ($this->status !== 'active') {
            return false;
        }

        $now = now();

        return $now->gte($this->valid_from) && $now->lte($this->valid_until);
    }

    public function isSupervisor(): bool
    {
        return in_array($this->role, ['supervisor', 'event_manager'], true);
    }

    public function isEventManager(): bool
    {
        return $this->role === 'event_manager';
    }

    public function canAccessZone(string $ticketZone = 'All'): bool
    {
        if ($this->zone === 'All' || $ticketZone === 'All') {
            return true;
        }

        return strcasecmp($this->zone, $ticketZone) === 0;
    }
}
