<?php

namespace App\Models;

use App\Services\DiscoveryCache;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Redis;

class TicketType extends Model
{
    use HasFactory;

    protected $fillable = [
        'event_id', 'name', 'description', 'price',
        'quantity_total', 'quantity_sold', 'quantity_reserved',
        'max_per_order', 'sales_start_at', 'sales_end_at', 'is_active',
    ];

    protected $casts = [
        'price' => 'decimal:2',
        'sales_start_at' => 'datetime',
        'sales_end_at' => 'datetime',
        'is_active' => 'boolean',
    ];

    protected static function booted(): void
    {
        static::saved(fn () => DiscoveryCache::flush());
        static::deleted(fn () => DiscoveryCache::flush());
    }

    public function event(): BelongsTo
    {
        return $this->belongsTo(Event::class);
    }

    /**
     * Tickets actually left to sell right now (DB total minus sold minus
     * whatever is currently held in Redis by other in-progress checkouts).
     */
    public function availableQuantity(): int
    {
        $redisHeld = 0;

        if (! Cache::has('oticket.redis_unavailable')) {
            try {
                $redisHeld = (int) Redis::get("ticket_type:{$this->id}:held") ?: 0;
            } catch (\Throwable $e) {
                Cache::put('oticket.redis_unavailable', true, now()->addSeconds(60));
                $redisHeld = 0;
            }
        }

        return max(0, $this->quantity_total - $this->quantity_sold - $redisHeld);
    }

    /**
     * Attempt to place a short-lived hold on $qty seats using a Redis
     * counter with a TTL. Returns true if the hold succeeded.
     *
     * NOTE: this is a simple counter-based hold suitable for
     * general-admission tickets (no seat map). Reserved seating (Phase 2)
     * needs per-seat locks instead of a single counter.
     */
    public function reserve(int $qty, string $holdKeySuffix, int $ttlSeconds = 600): bool
    {
        $key = "ticket_type:{$this->id}:held";
        $lockKey = "ticket_type:{$this->id}:lock";

        if (Cache::has('oticket.redis_unavailable')) {
            return ($this->quantity_total - $this->quantity_sold) >= $qty;
        }

        try {
            // Naive optimistic lock; swap for a proper Redis Lua script /
            // RedLock if you see contention under load.
            $acquired = Redis::set($lockKey, 1, 'EX', 5, 'NX');
            if (! $acquired) {
                return false;
            }

            try {
                if ($this->availableQuantity() < $qty) {
                    return false;
                }

                Redis::incrby($key, $qty);
                Redis::expire($key, $ttlSeconds);

                // Track this specific hold so it can be released independently
                // (e.g. order X reserved 2 seats) if the order expires.
                Redis::setex("order_hold:{$holdKeySuffix}:{$this->id}", $ttlSeconds, $qty);

                return true;
            } finally {
                Redis::del($lockKey);
            }
        } catch (\Throwable $e) {
            Cache::put('oticket.redis_unavailable', true, now()->addSeconds(60));
            Log::warning("Redis unavailable during ticket reservation, falling back to database check: {$e->getMessage()}");

            return ($this->quantity_total - $this->quantity_sold) >= $qty;
        }
    }

    public function releaseHold(string $holdKeySuffix): void
    {
        if (Cache::has('oticket.redis_unavailable')) {
            return;
        }

        try {
            $heldKey = "order_hold:{$holdKeySuffix}:{$this->id}";
            $qty = (int) Redis::get($heldKey) ?: 0;

            if ($qty > 0) {
                Redis::decrby("ticket_type:{$this->id}:held", $qty);
                Redis::del($heldKey);
            }
        } catch (\Throwable $e) {
            Cache::put('oticket.redis_unavailable', true, now()->addSeconds(60));
            Log::warning("Redis unavailable during releaseHold: {$e->getMessage()}");
        }
    }

    /** Whether this ticket type is free (price is zero). */
    public function isFree(): bool
    {
        return (float) $this->price === 0.0;
    }

    /** Whether all tickets in this type have been sold. */
    public function isSoldOut(): bool
    {
        return $this->quantity_sold >= $this->quantity_total;
    }

    public function isOnSale(): bool
    {
        return $this->is_active
            && ($this->sales_start_at === null || $this->sales_start_at->isPast())
            && ($this->sales_end_at === null || $this->sales_end_at->isFuture());
    }

    public function isEarlyBirdOver(): bool
    {
        $name = strtolower($this->name);

        return $this->isSaleEnded()
            && (
                str_contains($name, 'presale')
                || str_contains($name, 'pre-sale')
                || str_contains($name, 'early bird')
                || str_contains($name, 'early-bird')
            );
    }

    public function isSaleEnded(): bool
    {
        return $this->sales_end_at !== null && $this->sales_end_at->isPast();
    }
}
