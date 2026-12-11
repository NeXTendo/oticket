<?php

namespace App\Models;

use App\Services\DiscoveryCache;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Event extends Model
{
    use HasFactory;

    protected $fillable = [
        'organizer_id', 'series_id', 'name', 'slug', 'description', 'category', 'cover_image_path',
        'venue_name', 'venue_address', 'venue_lat', 'venue_lng',
        'starts_at', 'ends_at', 'status', 'scanner_limit',
    ];

    protected $casts = [
        'starts_at' => 'datetime',
        'ends_at' => 'datetime',
        'scanner_limit' => 'integer',
    ];

    protected static function booted(): void
    {
        static::saved(fn () => DiscoveryCache::flush());
        static::deleted(fn () => DiscoveryCache::flush());
    }

    public function organizer(): BelongsTo
    {
        return $this->belongsTo(Organizer::class);
    }

    public function series(): BelongsTo
    {
        return $this->belongsTo(EventSeries::class, 'series_id');
    }

    public function ticketTypes(): HasMany
    {
        return $this->hasMany(TicketType::class);
    }

    public function orders(): HasMany
    {
        return $this->hasMany(Order::class);
    }

    public function tickets(): HasMany
    {
        return $this->hasMany(Ticket::class);
    }

    public function staff(): HasMany
    {
        return $this->hasMany(EventStaff::class);
    }

    public function checkIns(): HasMany
    {
        return $this->hasMany(CheckIn::class);
    }

    public function getRouteKeyName(): string
    {
        return 'slug';
    }

    public function isPublished(): bool
    {
        return $this->status === 'published';
    }

    public function scopePublished($query)
    {
        return $query->where('status', 'published');
    }

    public function scopeUpcoming($query)
    {
        return $query->where('starts_at', '>=', now()->startOfDay());
    }

    public function getStartingPriceAttribute(): ?float
    {
        return $this->ticketTypes()->where('is_active', true)->min('price');
    }

    public function getBookingTypeAttribute(): string
    {
        if (in_array($this->category, ['travel', 'transit', 'bus', 'flight', 'ferry'])) {
            return 'travel';
        }
        if (in_array($this->category, ['services', 'service', 'tour', 'lounge'])) {
            return 'services';
        }

        return 'events';
    }

    public function getCategoryLabelAttribute(): string
    {
        return match ($this->category) {
            'travel' => 'Travel & Transit',
            'services', 'service' => 'Service',
            'music' => 'Concert',
            'tech' => 'Conference',
            'festival' => 'Festival',
            'sports' => 'Sports',
            'arts' => 'Arts & Culture',
            'nightlife' => 'Nightlife',
            default => ucfirst($this->category),
        };
    }

    public function getDiscoveryUrlAttribute(): string
    {
        return route('events.show', $this->slug);
    }

    public function getDiscoveryDateBadgeAttribute(): string
    {
        return $this->starts_at->format('D, M j');
    }

    public function getDiscoveryStartingPriceAttribute(): ?float
    {
        $price = $this->ticketTypes->first()?->price;

        return $price !== null ? (float) $price : null;
    }

    public function scopeForType($query, ?string $type)
    {
        if (! $type || $type === 'all') {
            return $query;
        }

        if ($type === 'travel') {
            return $query->whereIn('category', ['travel', 'transit', 'bus', 'flight', 'ferry']);
        }

        if ($type === 'services') {
            return $query->whereIn('category', ['services', 'service', 'tour', 'lounge']);
        }

        if ($type === 'events') {
            return $query->whereNotIn('category', ['travel', 'transit', 'bus', 'flight', 'ferry', 'services', 'service', 'tour', 'lounge']);
        }

        return $query;
    }
}
