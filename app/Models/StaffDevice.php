<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class StaffDevice extends Model
{
    use HasFactory;

    protected $table = 'staff_devices';

    protected $fillable = [
        'event_staff_id',
        'device_uuid',
        'device_name',
        'ip_address',
        'status',
        'last_active_at',
    ];

    protected $casts = [
        'last_active_at' => 'datetime',
    ];

    public function staff(): BelongsTo
    {
        return $this->belongsTo(EventStaff::class, 'event_staff_id');
    }

    public function checkIns(): HasMany
    {
        return $this->hasMany(CheckIn::class, 'staff_device_id');
    }

    public function isActive(): bool
    {
        return $this->status === 'active';
    }
}
