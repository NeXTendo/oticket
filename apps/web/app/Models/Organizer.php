<?php

namespace App\Models;

use App\Services\DiscoveryCache;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Organizer extends Model
{
    use HasFactory;

    protected $fillable = [
        'user_id', 'name', 'slug', 'logo_path', 'contact_email',
        'contact_phone', 'status', 'commission_rate', 'tier', 'payout_account',
    ];

    protected $casts = [
        'commission_rate' => 'decimal:2',
    ];

    protected static function booted(): void
    {
        static::saved(fn () => DiscoveryCache::flush());
        static::deleted(fn () => DiscoveryCache::flush());
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function events(): HasMany
    {
        return $this->hasMany(Event::class);
    }

    public function series(): HasMany
    {
        return $this->hasMany(EventSeries::class);
    }
}
