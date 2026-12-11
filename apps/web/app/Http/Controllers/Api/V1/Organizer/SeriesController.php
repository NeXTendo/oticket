<?php

namespace App\Http\Controllers\Api\V1\Organizer;

use App\Http\Controllers\Controller;
use App\Models\Event;
use App\Models\EventSeries;
use App\Models\TicketType;
use App\Models\User;
use App\Services\AuditLogger;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;
use Symfony\Component\HttpFoundation\File\UploadedFile;
use Throwable;

class SeriesController extends Controller
{
    public function index(Request $request): JsonResponse
    {
        $user = $this->user($request);
        $organizerIds = $user->organizers()->where('status', 'active')->pluck('id');

        $series = EventSeries::query()
            ->whereIn('organizer_id', $organizerIds)
            ->with([
                'organizer:id,name,slug',
                'events' => fn ($query) => $query
                    ->withCount(['orders', 'tickets'])
                    ->with('ticketTypes:id,event_id,quantity_total,quantity_sold')
                    ->orderBy('starts_at'),
            ])
            ->latest()
            ->paginate(25);

        return response()->json($series);
    }

    public function show(Request $request, EventSeries $series): JsonResponse
    {
        $this->authorizeOwnSeries($request, $series);

        $series->load([
            'organizer:id,name,slug',
            'events' => fn ($query) => $query
                ->withCount(['orders', 'tickets'])
                ->with('ticketTypes')
                ->orderBy('starts_at'),
        ]);

        $series->events->each(function (Event $event): void {
            $event->ticketTypes->each(function (TicketType $ticketType): void {
                $ticketType->setAttribute('available_quantity', $ticketType->availableQuantity());
            });
        });

        return response()->json(['data' => $series]);
    }

    public function update(Request $request, EventSeries $series, AuditLogger $auditLogger): JsonResponse
    {
        $user = $this->authorizeOwnSeries($request, $series);
        $data = $request->validate([
            'title' => ['sometimes', 'required', 'string', 'max:200'],
            'subtitle' => ['sometimes', 'nullable', 'string', 'max:120'],
            'description' => ['sometimes', 'nullable', 'string'],
            'category' => ['sometimes', 'required', 'string', 'max:50'],
            'cover_image_path' => ['sometimes', 'nullable', 'string', 'max:500'],
            'cover_image' => ['sometimes', 'nullable', 'image', 'mimes:jpeg,jpg,png,webp', 'max:5120'],
            'status' => ['sometimes', Rule::in(['draft', 'published'])],
        ]);

        if ($data === []) {
            return response()->json(['message' => 'No series fields were provided.'], 422);
        }

        $storedCoverPath = null;
        if ($request->file('cover_image') instanceof UploadedFile) {
            $storedCoverPath = $request->file('cover_image')->store('events', 'public');
            abort_if($storedCoverPath === false, 500, 'The series cover image could not be stored.');
            $data['cover_image_path'] = asset('storage/'.$storedCoverPath);
        }
        unset($data['cover_image']);

        try {
            DB::transaction(function () use ($series, $data, $request, $user, $auditLogger): void {
                $before = $series->only(['title', 'subtitle', 'status', 'category']);
                $series->fill($data)->save();

                $auditLogger->record($request, $user, 'organizer.series.updated', $series, [
                    'before' => $before,
                    'after' => $series->only(['title', 'subtitle', 'status', 'category']),
                ]);
            });
        } catch (Throwable $exception) {
            if ($storedCoverPath !== null) {
                Storage::disk('public')->delete($storedCoverPath);
            }

            throw $exception;
        }

        return response()->json(['data' => $series->fresh()->load('events.ticketTypes')]);
    }

    public function addDate(Request $request, EventSeries $series, AuditLogger $auditLogger): JsonResponse
    {
        $user = $this->authorizeOwnSeries($request, $series);

        $data = $request->validate([
            'label' => ['nullable', 'string', 'max:120'],
            'venue_name' => ['required', 'string', 'max:200'],
            'venue_address' => ['nullable', 'string', 'max:300'],
            'starts_at' => ['required', 'date'],
            'ends_at' => ['nullable', 'date', 'after:starts_at'],
            'status' => ['nullable', Rule::in(['draft', 'published'])],
            'ticket_types' => ['nullable', 'array', 'min:1'],
            'ticket_types.*.name' => ['required_with:ticket_types', 'string', 'max:100'],
            'ticket_types.*.description' => ['nullable', 'string', 'max:255'],
            'ticket_types.*.price' => ['required_with:ticket_types', 'numeric', 'min:0'],
            'ticket_types.*.quantity_total' => ['required_with:ticket_types', 'integer', 'min:1'],
            'ticket_types.*.max_per_order' => ['nullable', 'integer', 'min:1', 'max:100'],
            'ticket_types.*.is_active' => ['sometimes', 'boolean'],
        ]);

        $templateTiers = $data['ticket_types'] ?? $this->cloneTemplateTiers($series);
        abort_if($templateTiers === [], 422, 'Provide at least one ticket tier for this new date.');

        $event = DB::transaction(function () use ($series, $data, $templateTiers, $request, $user, $auditLogger): Event {
            $label = trim((string) ($data['label'] ?? ''));
            $eventName = $label !== ''
                ? $series->title.' — '.$label
                : $series->title.' · '.Carbon::parse($data['starts_at'])->format('j M Y');

            $slug = Str::slug($eventName);
            if (Event::query()->where('slug', $slug)->exists()) {
                $slug .= '-'.Str::lower(Str::random(6));
            }

            $event = Event::query()->create([
                'organizer_id' => $series->organizer_id,
                'series_id' => $series->id,
                'name' => $eventName,
                'slug' => $slug,
                'description' => $series->description,
                'category' => $series->category,
                'cover_image_path' => $series->cover_image_path,
                'venue_name' => $data['venue_name'],
                'venue_address' => $data['venue_address'] ?? null,
                'starts_at' => $data['starts_at'],
                'ends_at' => $data['ends_at'] ?? null,
                'status' => $data['status'] ?? $series->status,
            ]);

            foreach ($templateTiers as $tier) {
                $event->ticketTypes()->create([
                    'name' => $tier['name'],
                    'description' => $tier['description'] ?? null,
                    'price' => $tier['price'],
                    'quantity_total' => $tier['quantity_total'],
                    'quantity_sold' => 0,
                    'quantity_reserved' => 0,
                    'max_per_order' => $tier['max_per_order'] ?? 10,
                    'is_active' => (bool) ($tier['is_active'] ?? true),
                ]);
            }

            $auditLogger->record($request, $user, 'organizer.series.date_added', $event, [
                'series_id' => $series->id,
                'series_title' => $series->title,
                'starts_at' => $event->starts_at?->toIso8601String(),
            ]);

            return $event->load('ticketTypes');
        });

        return response()->json(['data' => $event], 201);
    }

    /**
     * @return array<int, array<string, mixed>>
     */
    private function cloneTemplateTiers(EventSeries $series): array
    {
        $latestEvent = $series->events()->with('ticketTypes')->latest('starts_at')->first();

        if ($latestEvent === null) {
            return [];
        }

        return $latestEvent->ticketTypes->map(fn (TicketType $tier): array => [
            'name' => $tier->name,
            'description' => $tier->description,
            'price' => $tier->price,
            'quantity_total' => $tier->quantity_total,
            'max_per_order' => $tier->max_per_order,
            'is_active' => $tier->is_active,
        ])->all();
    }

    private function authorizeOwnSeries(Request $request, EventSeries $series): User
    {
        $user = $this->user($request);

        abort_unless(
            $user->organizers()
                ->where('status', 'active')
                ->whereKey($series->organizer_id)
                ->exists(),
            404,
        );

        return $user;
    }

    private function user(Request $request): User
    {
        $user = $request->user();
        abort_unless($user instanceof User, 401);

        return $user;
    }
}
