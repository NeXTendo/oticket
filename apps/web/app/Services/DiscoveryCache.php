<?php

namespace App\Services;

use App\Models\Event;
use App\Models\EventSeries;
use App\Models\Organizer;
use App\Models\TicketType;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Support\Facades\Cache;

class DiscoveryCache
{
    public const FEATURED_KEY = 'discovery.featured_events';

    public const UPCOMING_KEY = 'discovery.upcoming_events';

    /**
     * @return Collection<int, Event|EventSeries>
     */
    public static function featuredEvents(): Collection
    {
        $rows = Cache::remember(self::FEATURED_KEY, now()->addMinutes(5), function (): array {
            $standalone = Event::query()
                ->whereNull('series_id')
                ->published()
                ->upcoming()
                ->with('organizer')
                ->addSelect([
                    'tickets_sold' => TicketType::query()
                        ->selectRaw('COALESCE(SUM(quantity_sold), 0)')
                        ->whereColumn('event_id', 'events.id'),
                ])
                ->get()
                ->map(fn (Event $event): array => [
                    ...self::serializeEvent($event, includeTicketTypes: false),
                    'sort_sold' => (int) ($event->getAttribute('tickets_sold') ?? 0),
                    'sort_starts_at' => $event->starts_at?->getTimestamp() ?? PHP_INT_MAX,
                    'sort_id' => $event->id,
                ]);

            $series = self::buildSeriesRows(includeMinPrice: false);

            return $standalone
                ->concat($series)
                ->sort(function (array $a, array $b): int {
                    return ($b['sort_sold'] <=> $a['sort_sold'])
                        ?: ($a['sort_starts_at'] <=> $b['sort_starts_at'])
                        ?: ($a['sort_id'] <=> $b['sort_id']);
                })
                ->take(3)
                ->values()
                ->all();
        });

        return self::hydrateItems($rows);
    }

    /**
     * @return Collection<int, Event|EventSeries>
     */
    public static function upcomingEvents(): Collection
    {
        $rows = Cache::remember(self::UPCOMING_KEY, now()->addMinutes(5), function (): array {
            $standalone = Event::query()
                ->whereNull('series_id')
                ->published()
                ->upcoming()
                ->with([
                    'organizer',
                    'ticketTypes' => fn ($query) => $query->where('is_active', true)->orderBy('price'),
                ])
                ->orderBy('starts_at')
                ->get()
                ->map(fn (Event $event): array => [
                    ...self::serializeEvent($event, includeTicketTypes: true),
                    'sort_starts_at' => $event->starts_at?->getTimestamp() ?? PHP_INT_MAX,
                    'sort_id' => $event->id,
                ]);

            $series = self::buildSeriesRows(includeMinPrice: true);

            return $standalone
                ->concat($series)
                ->sort(function (array $a, array $b): int {
                    return ($a['sort_starts_at'] <=> $b['sort_starts_at'])
                        ?: ($a['sort_id'] <=> $b['sort_id']);
                })
                ->values()
                ->all();
        });

        return self::hydrateItems($rows);
    }

    public static function flush(): void
    {
        Cache::forget(self::FEATURED_KEY);
        Cache::forget(self::UPCOMING_KEY);
    }

    /**
     * @return \Illuminate\Support\Collection<int, array<string, mixed>>
     */
    private static function buildSeriesRows(bool $includeMinPrice): \Illuminate\Support\Collection
    {
        return EventSeries::query()
            ->published()
            ->with([
                'organizer',
                'events' => function ($query) use ($includeMinPrice): void {
                    $query->published()
                        ->upcoming()
                        ->orderBy('starts_at');

                    if ($includeMinPrice) {
                        $query->with(['ticketTypes' => fn ($q) => $q->where('is_active', true)->orderBy('price')]);
                    } else {
                        $query->with('ticketTypes:id,event_id,quantity_sold');
                    }
                },
            ])
            ->get()
            ->filter(fn (EventSeries $series): bool => $series->events->isNotEmpty())
            ->map(function (EventSeries $series) use ($includeMinPrice): array {
                $upcoming = $series->events;
                $firstEvent = $upcoming->first();
                $lastEvent = $upcoming->last();
                $venues = $upcoming->pluck('venue_name')->filter()->unique()->values();

                $venueLabel = match (true) {
                    $venues->count() === 1 => (string) $venues->first(),
                    $venues->count() > 1 => $venues->first().' + '.($venues->count() - 1).' more',
                    default => 'Multiple venues',
                };

                $sold = $upcoming->sum(fn (Event $event): int => (int) $event->ticketTypes->sum('quantity_sold'));

                $minPrice = null;
                if ($includeMinPrice) {
                    $minPrice = $upcoming
                        ->flatMap(fn (Event $event) => $event->ticketTypes)
                        ->min('price');
                }

                $attributes = [
                    ...$series->getAttributes(),
                    'starts_at' => $firstEvent?->starts_at?->toDateTimeString(),
                    'ends_at' => $lastEvent?->starts_at?->toDateTimeString(),
                    'venue_name' => $venueLabel,
                    'upcoming_dates_count' => $upcoming->count(),
                    'min_price' => $minPrice,
                    'search_venues' => $venues->implode(' '),
                ];

                return [
                    'kind' => 'series',
                    'attributes' => $attributes,
                    'organizer' => $series->organizer?->getAttributes(),
                    'sort_sold' => $sold,
                    'sort_starts_at' => $firstEvent?->starts_at?->getTimestamp() ?? PHP_INT_MAX,
                    'sort_id' => $series->id,
                ];
            });
    }

    /**
     * @return array<string, mixed>
     */
    private static function serializeEvent(Event $event, bool $includeTicketTypes): array
    {
        return [
            'kind' => 'event',
            'attributes' => $event->getAttributes(),
            'organizer' => $event->relationLoaded('organizer') && $event->organizer !== null
                ? $event->organizer->getAttributes()
                : null,
            'ticket_types' => $includeTicketTypes && $event->relationLoaded('ticketTypes')
                ? $event->ticketTypes->map(fn (TicketType $ticketType): array => $ticketType->getAttributes())->all()
                : null,
        ];
    }

    /**
     * @param  array<int, array<string, mixed>>  $rows
     * @return Collection<int, Event|EventSeries>
     */
    private static function hydrateItems(array $rows): Collection
    {
        $items = [];

        foreach ($rows as $row) {
            if (($row['kind'] ?? 'event') === 'series') {
                $series = (new EventSeries)->forceFill($row['attributes'] ?? []);
                $series->exists = true;
                $series->wasRecentlyCreated = false;

                if (is_array($row['organizer'] ?? null)) {
                    $organizer = (new Organizer)->forceFill($row['organizer']);
                    $organizer->exists = true;
                    $series->setRelation('organizer', $organizer);
                } else {
                    $series->setRelation('organizer', null);
                }

                $items[] = $series;

                continue;
            }

            $event = (new Event)->forceFill($row['attributes'] ?? []);
            $event->exists = true;
            $event->wasRecentlyCreated = false;

            if (is_array($row['organizer'] ?? null)) {
                $organizer = (new Organizer)->forceFill($row['organizer']);
                $organizer->exists = true;
                $event->setRelation('organizer', $organizer);
            } else {
                $event->setRelation('organizer', null);
            }

            if (is_array($row['ticket_types'] ?? null)) {
                $ticketTypes = new Collection(array_map(function (array $attrs): TicketType {
                    $ticketType = (new TicketType)->forceFill($attrs);
                    $ticketType->exists = true;

                    return $ticketType;
                }, $row['ticket_types']));
                $event->setRelation('ticketTypes', $ticketTypes);
            }

            $items[] = $event;
        }

        return new Collection($items);
    }
}
