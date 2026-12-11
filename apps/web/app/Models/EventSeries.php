<?php

namespace App\Models;

use App\Services\DiscoveryCache;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class EventSeries extends Model
{
    use HasFactory;

    protected $table = 'event_series';

    protected $fillable = [
        'organizer_id',
        'title',
        'slug',
        'subtitle',
        'description',
        'category',
        'cover_image_path',
        'status',
    ];

    protected $casts = [
        'starts_at' => 'datetime',
        'ends_at' => 'datetime',
        'upcoming_dates_count' => 'integer',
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

    public function events(): HasMany
    {
        return $this->hasMany(Event::class, 'series_id')->orderBy('starts_at');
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

    public function getBookingTypeAttribute(): string
    {
        if (in_array($this->category, ['travel', 'transit', 'bus', 'flight', 'ferry'], true)) {
            return 'travel';
        }

        if (in_array($this->category, ['services', 'service', 'tour', 'lounge'], true)) {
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

    public function getNameAttribute(): string
    {
        return $this->title;
    }

    public function getDiscoveryUrlAttribute(): string
    {
        return route('series.show', $this->slug);
    }

    public function getDiscoveryDateBadgeAttribute(): string
    {
        $count = (int) ($this->attributes['upcoming_dates_count'] ?? 0);

        return $count.' '.($count === 1 ? 'date' : 'dates');
    }

    public function getDiscoveryDateSummaryAttribute(): string
    {
        $start = $this->starts_at;
        $end = $this->ends_at;

        if (! $start) {
            return $this->discovery_date_badge;
        }

        if (! $end || $start->isSameDay($end)) {
            return $start->format('D, M j');
        }

        return $start->format('M j').' – '.$end->format('M j');
    }

    public function getDiscoveryStartingPriceAttribute(): ?float
    {
        $price = $this->attributes['min_price'] ?? null;

        return $price !== null ? (float) $price : null;
    }
}
