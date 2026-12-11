<?php

namespace App\Http\Controllers\Api\V1\Organizer;

use App\Http\Controllers\Controller;
use App\Models\CheckIn;
use App\Models\Event;
use App\Models\EventSeries;
use App\Models\OrderItem;
use App\Models\Ticket;
use App\Models\TicketType;
use App\Models\User;
use App\Services\AuditLogger;
use App\Services\CheckInService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;
use Illuminate\Validation\ValidationException;
use Symfony\Component\HttpFoundation\File\UploadedFile;
use Throwable;

class EventController extends Controller
{
    public function index(Request $request): JsonResponse
    {
        $user = $this->user($request);
        $organizerIds = $user->organizers()->where('status', 'active')->pluck('id');

        $events = Event::query()
            ->whereIn('organizer_id', $organizerIds)
            ->with(['ticketTypes', 'series:id,title,slug'])
            ->withCount(['orders', 'tickets'])
            ->orderByDesc('starts_at')
            ->paginate(25);
        $events->getCollection()->each(function (Event $event): void {
            $event->ticketTypes->each(function (TicketType $ticketType): void {
                $ticketType->setAttribute('available_quantity', $ticketType->availableQuantity());
            });
        });

        return response()->json($events);
    }

    public function store(Request $request, AuditLogger $auditLogger): JsonResponse
    {
        $user = $this->user($request);
        $isMultiDate = $request->boolean('is_multi_date');
        $data = $request->validate([
            'organizer_id' => [
                'required',
                'integer',
                Rule::exists('organizers', 'id')->where(
                    fn ($query) => $query->where('user_id', $user->id)->where('status', 'active')
                ),
            ],
            'series_id' => [
                'nullable',
                'integer',
                Rule::exists('event_series', 'id')->where(
                    fn ($query) => $query->where('organizer_id', $request->input('organizer_id'))
                ),
            ],
            'is_multi_date' => ['sometimes', 'boolean'],
            'series_subtitle' => ['nullable', 'string', 'max:120'],
            'name' => ['required', 'string', 'max:200'],
            'description' => ['required', 'string'],
            'category' => ['required', 'string', 'max:50'],
            'cover_image_path' => ['nullable', 'string', 'max:500'],
            'cover_image' => ['nullable', 'image', 'mimes:jpeg,jpg,png,webp', 'max:5120'],
            'venue_name' => [$isMultiDate ? 'nullable' : 'required', 'string', 'max:200'],
            'venue_address' => ['nullable', 'string', 'max:300'],
            'venue_lat' => ['nullable', 'numeric', 'between:-90,90'],
            'venue_lng' => ['nullable', 'numeric', 'between:-180,180'],
            'starts_at' => [$isMultiDate ? 'nullable' : 'required', 'date'],
            'ends_at' => ['nullable', 'date', 'after:starts_at'],
            'dates' => [$isMultiDate ? 'required' : 'sometimes', 'array', $isMultiDate ? 'min:1' : 'min:0'],
            'dates.*.label' => ['nullable', 'string', 'max:120'],
            'dates.*.venue_name' => ['required_with:dates', 'string', 'max:200'],
            'dates.*.venue_address' => ['nullable', 'string', 'max:300'],
            'dates.*.starts_at' => ['required_with:dates', 'date'],
            'dates.*.ends_at' => ['nullable', 'date', 'after:dates.*.starts_at'],
            'status' => ['required', Rule::in(['draft', 'published'])],
            'ticket_types' => ['required', 'array', 'min:1'],
            'ticket_types.*.name' => ['required', 'string', 'max:100'],
            'ticket_types.*.description' => ['nullable', 'string', 'max:255'],
            'ticket_types.*.price' => ['required', 'numeric', 'min:0'],
            'ticket_types.*.quantity_total' => ['required', 'integer', 'min:1'],
            'ticket_types.*.max_per_order' => ['nullable', 'integer', 'min:1', 'max:100'],
            'ticket_types.*.sales_start_at' => ['nullable', 'date'],
            'ticket_types.*.sales_end_at' => ['nullable', 'date'],
            'ticket_types.*.is_active' => ['sometimes', 'boolean'],
        ]);

        if ($isMultiDate) {
            $earliestStart = collect($data['dates'])
                ->pluck('starts_at')
                ->sort()
                ->first();
            $this->validateSaleWindows($data['ticket_types'], (string) $earliestStart);
        } else {
            $this->validateSaleWindows($data['ticket_types'], $data['starts_at']);
        }

        $coverImagePath = $data['cover_image_path'] ?? null;
        unset($data['cover_image_path'], $data['cover_image']);
        $storedCoverPath = null;
        if ($request->file('cover_image') instanceof UploadedFile) {
            $storedCoverPath = $request->file('cover_image')->store('events', 'public');
            abort_if($storedCoverPath === false, 500, 'The event cover image could not be stored.');
            $coverImagePath = asset('storage/'.$storedCoverPath);
        }

        try {
            if ($isMultiDate) {
                $result = DB::transaction(function () use ($data, $coverImagePath, $request, $user, $auditLogger): array {
                    $seriesSlug = Str::slug($data['name']);
                    if (EventSeries::query()->where('slug', $seriesSlug)->exists()) {
                        $seriesSlug .= '-'.Str::lower(Str::random(6));
                    }

                    $series = EventSeries::query()->create([
                        'organizer_id' => $data['organizer_id'],
                        'title' => $data['name'],
                        'slug' => $seriesSlug,
                        'subtitle' => $data['series_subtitle'] ?? null,
                        'description' => $data['description'],
                        'category' => $data['category'],
                        'cover_image_path' => $coverImagePath,
                        'status' => $data['status'],
                    ]);

                    $createdEvents = [];

                    foreach ($data['dates'] as $dateEntry) {
                        $label = trim((string) ($dateEntry['label'] ?? ''));
                        $eventName = $label !== ''
                            ? $data['name'].' — '.$label
                            : $data['name'].' · '.Carbon::parse($dateEntry['starts_at'])->format('j M Y');

                        $slug = Str::slug($eventName);
                        if (Event::query()->where('slug', $slug)->exists()) {
                            $slug .= '-'.Str::lower(Str::random(6));
                        }

                        $event = Event::query()->create([
                            'organizer_id' => $data['organizer_id'],
                            'series_id' => $series->id,
                            'name' => $eventName,
                            'slug' => $slug,
                            'description' => $data['description'],
                            'category' => $data['category'],
                            'cover_image_path' => $coverImagePath,
                            'venue_name' => $dateEntry['venue_name'],
                            'venue_address' => $dateEntry['venue_address'] ?? null,
                            'starts_at' => $dateEntry['starts_at'],
                            'ends_at' => $dateEntry['ends_at'] ?? null,
                            'status' => $data['status'],
                        ]);

                        foreach ($data['ticket_types'] as $ticketType) {
                            $event->ticketTypes()->create([
                                'name' => $ticketType['name'],
                                'description' => $ticketType['description'] ?? null,
                                'price' => $ticketType['price'],
                                'quantity_total' => $ticketType['quantity_total'],
                                'quantity_sold' => 0,
                                'quantity_reserved' => 0,
                                'max_per_order' => $ticketType['max_per_order'] ?? 10,
                                'sales_start_at' => $ticketType['sales_start_at'] ?? null,
                                'sales_end_at' => $ticketType['sales_end_at'] ?? null,
                                'is_active' => (bool) ($ticketType['is_active'] ?? true),
                            ]);
                        }

                        if ($event->status === 'published') {
                            abort_unless(
                                $event->ticketTypes()->where('is_active', true)->exists(),
                                422,
                                'Add an active ticket type before publishing this event.'
                            );
                        }

                        $createdEvents[] = $event->load('ticketTypes');
                    }

                    $auditLogger->record($request, $user, 'organizer.series.created', $series, [
                        'organizer_id' => $series->organizer_id,
                        'title' => $series->title,
                        'dates_count' => count($createdEvents),
                    ]);

                    return [
                        'data' => $createdEvents[0],
                        'series' => $series->load('events.ticketTypes'),
                    ];
                });

                return response()->json($result, 201);
            }

            $event = DB::transaction(function () use ($data, $coverImagePath, $request, $user, $auditLogger): Event {
                $slug = Str::slug($data['name']);
                if (Event::query()->where('slug', $slug)->exists()) {
                    $slug .= '-'.Str::lower(Str::random(6));
                }

                $event = Event::query()->create([
                    'organizer_id' => $data['organizer_id'],
                    'series_id' => $data['series_id'] ?? null,
                    'name' => $data['name'],
                    'slug' => $slug,
                    'description' => $data['description'],
                    'category' => $data['category'],
                    'cover_image_path' => $coverImagePath,
                    'venue_name' => $data['venue_name'],
                    'venue_address' => $data['venue_address'] ?? null,
                    'venue_lat' => $data['venue_lat'] ?? null,
                    'venue_lng' => $data['venue_lng'] ?? null,
                    'starts_at' => $data['starts_at'],
                    'ends_at' => $data['ends_at'] ?? null,
                    'status' => $data['status'],
                ]);

                foreach ($data['ticket_types'] as $ticketType) {
                    $event->ticketTypes()->create([
                        'name' => $ticketType['name'],
                        'description' => $ticketType['description'] ?? null,
                        'price' => $ticketType['price'],
                        'quantity_total' => $ticketType['quantity_total'],
                        'quantity_sold' => 0,
                        'quantity_reserved' => 0,
                        'max_per_order' => $ticketType['max_per_order'] ?? 10,
                        'sales_start_at' => $ticketType['sales_start_at'] ?? null,
                        'sales_end_at' => $ticketType['sales_end_at'] ?? null,
                        'is_active' => (bool) ($ticketType['is_active'] ?? true),
                    ]);
                }

                if ($event->status === 'published') {
                    abort_unless(
                        $event->ticketTypes()->where('is_active', true)->exists(),
                        422,
                        'Add an active ticket type before publishing this event.'
                    );
                }

                $auditLogger->record($request, $user, 'organizer.event.created', $event, [
                    'organizer_id' => $event->organizer_id,
                    'name' => $event->name,
                    'status' => $event->status,
                ]);

                return $event->load('ticketTypes');
            });
        } catch (Throwable $exception) {
            if ($storedCoverPath !== null) {
                Storage::disk('public')->delete($storedCoverPath);
            }

            throw $exception;
        }

        return response()->json(['data' => $event], 201);
    }

    public function show(Request $request, Event $event): JsonResponse
    {
        $this->authorizeOwnEvent($request, $event);
        $event->load(['ticketTypes', 'series:id,title,slug'])->ticketTypes->each(function (TicketType $ticketType): void {
            $ticketType->setAttribute('available_quantity', $ticketType->availableQuantity());
        });

        return response()->json([
            'data' => $event,
            'orders_count' => $event->orders()->count(),
            'tickets_issued' => $event->tickets()->count(),
            'checked_in' => $event->tickets()->where('status', 'used')->count(),
            'ticket_sales_zmw' => (float) $event->orders()->where('status', 'paid')->sum('subtotal'),
        ]);
    }

    public function attendees(Request $request, Event $event): JsonResponse
    {
        $this->authorizeOwnEvent($request, $event);
        $filters = $request->validate([
            'search' => ['sometimes', 'string', 'max:100'],
            'status' => ['sometimes', Rule::in(['valid', 'used', 'cancelled', 'void'])],
        ]);

        $tickets = Ticket::query()
            ->where('event_id', $event->id)
            ->with([
                'ticketType:id,name',
                'orderItem.order:id,order_number,buyer_name,buyer_email',
            ])
            ->when(isset($filters['status']), fn ($query) => $query->where('status', $filters['status']))
            ->when(isset($filters['search']), function ($query) use ($filters): void {
                $search = '%'.$filters['search'].'%';
                $query->where(function ($query) use ($search): void {
                    $query->where('ticket_code', 'like', $search)
                        ->orWhere('holder_name', 'like', $search)
                        ->orWhereHas('orderItem.order', function ($query) use ($search): void {
                            $query->where('buyer_name', 'like', $search)
                                ->orWhere('buyer_email', 'like', $search);
                        });
                });
            })
            ->latest('created_at')
            ->paginate(50);

        $tickets->getCollection()->transform(fn (Ticket $ticket): array => [
            'id' => $ticket->id,
            'ticket_code' => $ticket->ticket_code,
            'attendee_name' => $ticket->holder_name ?: $ticket->orderItem?->order?->buyer_name,
            'buyer_email' => $ticket->orderItem?->order?->buyer_email,
            'ticket_type' => $ticket->ticketType?->name,
            'order_number' => $ticket->orderItem?->order?->order_number,
            'status' => $ticket->status,
            'checked_in_at' => $ticket->checked_in_at?->toIso8601String(),
        ]);

        return response()->json($tickets);
    }

    public function checkIns(Request $request, Event $event): JsonResponse
    {
        $this->authorizeOwnEvent($request, $event);

        $checkIns = CheckIn::query()
            ->where('event_id', $event->id)
            ->with(['ticket:id,ticket_code,holder_name,ticket_type_id', 'ticket.ticketType:id,name'])
            ->latest('scanned_at')
            ->paginate(50);

        $checkIns->getCollection()->transform(fn (CheckIn $checkIn): array => [
            'id' => $checkIn->id,
            'ticket_id' => $checkIn->ticket_id,
            'ticket_code' => $checkIn->ticket_code_scanned,
            'attendee_name' => $checkIn->ticket?->holder_name,
            'ticket_type' => $checkIn->ticket?->ticketType?->name,
            'result' => $checkIn->result,
            'reason' => $checkIn->result_reason,
            'gate' => $checkIn->gate,
            'scanned_by' => $checkIn->scanned_by_name,
            'scanned_at' => $checkIn->scanned_at?->toIso8601String(),
        ]);

        return response()->json($checkIns);
    }

    public function scan(Request $request, Event $event, CheckInService $checkInService): JsonResponse
    {
        $user = $this->authorizeOwnEvent($request, $event);
        $data = $request->validate([
            'ticket_code' => ['required', 'string', 'max:200'],
            'gate' => ['nullable', 'string', 'max:100'],
        ]);
        $result = $checkInService->scan(
            $data['ticket_code'],
            $event,
            scannedBy: $user,
            gate: $data['gate'] ?? null,
            ipAddress: $request->ip(),
        );

        return response()->json([
            'data' => [
                'ok' => $result['ok'],
                'status' => $result['status'],
                'message' => $result['message'],
                'ticket_code' => $result['ticket']?->ticket_code,
                'attendee_name' => $result['ticket']?->holder_name,
                'ticket_type' => $result['ticket']?->ticketType?->name,
            ],
        ], $result['ok'] ? 200 : 422);
    }

    public function reverseCheckIn(
        Request $request,
        Event $event,
        string $ticket,
        CheckInService $checkInService,
        AuditLogger $auditLogger
    ): JsonResponse {
        $user = $this->authorizeOwnEvent($request, $event);
        $ticketModel = Ticket::query()->where('event_id', $event->id)->findOrFail($ticket);
        $data = $request->validate([
            'reason' => ['required', 'string', 'max:500'],
        ]);

        $result = DB::transaction(function () use ($request, $user, $ticketModel, $data, $checkInService, $auditLogger): array {
            $result = $checkInService->reverseCheckIn(
                $ticketModel,
                $data['reason'],
                $user,
                $request->ip(),
            );

            if (! $result['ok']) {
                throw ValidationException::withMessages(['ticket' => $result['message']]);
            }

            $auditLogger->record($request, $user, 'organizer.ticket.check_in_reversed', $result['check_in'], [
                'ticket_id' => $ticketModel->id,
                'reason' => $data['reason'],
            ]);

            return $result;
        });

        return response()->json(['data' => [
            'message' => $result['message'],
            'ticket_code' => $result['ticket']->ticket_code,
        ]]);
    }

    public function update(Request $request, Event $event, AuditLogger $auditLogger): JsonResponse
    {
        $user = $this->authorizeOwnEvent($request, $event);
        $data = $request->validate([
            'name' => ['sometimes', 'required', 'string', 'max:200'],
            'description' => ['sometimes', 'required', 'string'],
            'category' => ['sometimes', 'required', 'string', 'max:50'],
            'cover_image_path' => ['sometimes', 'nullable', 'string', 'max:500'],
            'cover_image' => ['sometimes', 'nullable', 'image', 'mimes:jpeg,jpg,png,webp', 'max:5120'],
            'venue_name' => ['sometimes', 'required', 'string', 'max:200'],
            'venue_address' => ['sometimes', 'nullable', 'string', 'max:300'],
            'venue_lat' => ['sometimes', 'nullable', 'numeric', 'between:-90,90'],
            'venue_lng' => ['sometimes', 'nullable', 'numeric', 'between:-180,180'],
            'starts_at' => ['sometimes', 'required', 'date'],
            'ends_at' => ['sometimes', 'nullable', 'date'],
            'status' => ['sometimes', Rule::in(['draft', 'published'])],
            'ticket_types' => ['sometimes', 'required', 'array', 'min:1'],
            'ticket_types.*.id' => ['nullable', 'integer'],
            'ticket_types.*.name' => ['required_with:ticket_types', 'string', 'max:100'],
            'ticket_types.*.description' => ['nullable', 'string', 'max:255'],
            'ticket_types.*.price' => ['required_with:ticket_types', 'numeric', 'min:0'],
            'ticket_types.*.quantity_total' => ['required_with:ticket_types', 'integer', 'min:1'],
            'ticket_types.*.max_per_order' => ['nullable', 'integer', 'min:1', 'max:100'],
            'ticket_types.*.sales_start_at' => ['nullable', 'date'],
            'ticket_types.*.sales_end_at' => ['nullable', 'date'],
            'ticket_types.*.is_active' => ['sometimes', 'boolean'],
        ]);

        if ($data === []) {
            return response()->json(['message' => 'No event fields were provided.'], 422);
        }

        if (isset($data['ends_at']) && $data['ends_at'] !== null) {
            $request->validate([
                'ends_at' => ['after:'.($data['starts_at'] ?? $event->starts_at->toDateTimeString())],
            ]);
        }

        if (isset($data['ticket_types'])) {
            $this->validateSaleWindows(
                $data['ticket_types'],
                $data['starts_at'] ?? $event->starts_at->toDateTimeString()
            );
        }

        $storedCoverPath = null;
        if ($request->file('cover_image') instanceof UploadedFile) {
            $storedCoverPath = $request->file('cover_image')->store('events', 'public');
            abort_if($storedCoverPath === false, 500, 'The event cover image could not be stored.');
            $data['cover_image_path'] = asset('storage/'.$storedCoverPath);
        }
        unset($data['cover_image']);

        try {
            DB::transaction(function () use ($event, $data, $request, $user, $auditLogger): void {
                $event = Event::query()->whereKey($event->id)->lockForUpdate()->firstOrFail();
                $before = $event->only(['name', 'status', 'category']);
                $ticketTypes = $data['ticket_types'] ?? null;
                unset($data['ticket_types']);
                $event->fill($data)->save();

                if ($ticketTypes !== null) {
                    $this->syncTicketTypes($event, $ticketTypes);
                }

                if ($event->status === 'published') {
                    abort_unless(
                        $event->ticketTypes()->where('is_active', true)->exists(),
                        422,
                        'Add an active ticket type before publishing this event.'
                    );
                }

                $auditLogger->record($request, $user, 'organizer.event.updated', $event, [
                    'before' => $before,
                    'after' => $event->only(['name', 'status', 'category']),
                    'ticket_types_updated' => $ticketTypes !== null,
                ]);
            });
        } catch (Throwable $exception) {
            if ($storedCoverPath !== null) {
                Storage::disk('public')->delete($storedCoverPath);
            }

            throw $exception;
        }

        return response()->json(['data' => $event->fresh()->load('ticketTypes')]);
    }

    public function destroy(Request $request, Event $event, AuditLogger $auditLogger): JsonResponse
    {
        $user = $this->authorizeOwnEvent($request, $event);
        abort_if($event->orders()->exists() || $event->tickets()->exists(), 409, 'Events with sales cannot be deleted.');

        DB::transaction(function () use ($request, $event, $user, $auditLogger): void {
            $auditLogger->record($request, $user, 'organizer.event.deleted', $event, [
                'name' => $event->name,
                'status' => $event->status,
            ]);
            $event->delete();
        });

        return response()->json([], 204);
    }

    /**
     * @param  array<int, array<string, mixed>>  $ticketTypes
     */
    private function validateSaleWindows(array $ticketTypes, string $eventStartsAt): void
    {
        $errors = [];
        $eventStart = Carbon::parse($eventStartsAt);

        foreach ($ticketTypes as $index => $ticketType) {
            $saleStart = $ticketType['sales_start_at'] ?? null;
            $saleEnd = $ticketType['sales_end_at'] ?? null;
            $name = Str::lower($ticketType['name'] ?? '');

            if ((Str::contains($name, 'presale') || Str::contains($name, 'pre-sale')) && $saleEnd === null) {
                $errors["ticket_types.{$index}.sales_end_at"] = 'Presale ticket types must have a sale end date.';
            }

            if ($saleStart !== null && Carbon::parse($saleStart)->greaterThanOrEqualTo($eventStart)) {
                $errors["ticket_types.{$index}.sales_start_at"] = 'Ticket sales must start before the event.';
            }

            if ($saleEnd !== null && Carbon::parse($saleEnd)->greaterThanOrEqualTo($eventStart)) {
                $errors["ticket_types.{$index}.sales_end_at"] = 'Ticket sales must end before the event starts.';
            }

            if ($saleStart !== null && $saleEnd !== null && Carbon::parse($saleEnd)->lessThanOrEqualTo($saleStart)) {
                $errors["ticket_types.{$index}.sales_end_at"] = 'Ticket sales must end after they start.';
            }
        }

        if ($errors !== []) {
            throw ValidationException::withMessages($errors);
        }
    }

    /**
     * @param  array<int, array<string, mixed>>  $incomingTicketTypes
     */
    private function syncTicketTypes(Event $event, array $incomingTicketTypes): void
    {
        $existingTicketTypes = $event->ticketTypes()->lockForUpdate()->get()->keyBy('id');
        $retainedIds = [];

        foreach ($incomingTicketTypes as $index => $ticketTypeData) {
            $ticketTypeId = isset($ticketTypeData['id']) ? (int) $ticketTypeData['id'] : null;
            $ticketType = $ticketTypeId === null ? null : $existingTicketTypes->get($ticketTypeId);

            if ($ticketTypeId !== null && ! $ticketType instanceof TicketType) {
                throw ValidationException::withMessages([
                    "ticket_types.{$index}.id" => 'The selected ticket type does not belong to this event.',
                ]);
            }

            if ($ticketType instanceof TicketType && (int) $ticketTypeData['quantity_total'] < $ticketType->quantity_sold + $ticketType->quantity_reserved) {
                throw ValidationException::withMessages([
                    "ticket_types.{$index}.quantity_total" => 'Ticket quantity cannot be lower than tickets already sold or reserved.',
                ]);
            }

            $attributes = [
                'name' => $ticketTypeData['name'],
                'description' => $ticketTypeData['description'] ?? null,
                'price' => $ticketTypeData['price'],
                'quantity_total' => $ticketTypeData['quantity_total'],
                'max_per_order' => $ticketTypeData['max_per_order'] ?? 10,
                'sales_start_at' => $ticketTypeData['sales_start_at'] ?? null,
                'sales_end_at' => $ticketTypeData['sales_end_at'] ?? null,
                'is_active' => (bool) ($ticketTypeData['is_active'] ?? true),
            ];

            if ($ticketType instanceof TicketType) {
                $ticketType->fill($attributes)->save();
                $retainedIds[] = $ticketType->id;
            } else {
                $createdTicketType = $event->ticketTypes()->create([
                    ...$attributes,
                    'quantity_sold' => 0,
                    'quantity_reserved' => 0,
                ]);
                $retainedIds[] = $createdTicketType->id;
            }
        }

        foreach ($existingTicketTypes as $existingTicketType) {
            if (in_array($existingTicketType->id, $retainedIds, true)) {
                continue;
            }

            if (
                $existingTicketType->quantity_sold > 0
                || $existingTicketType->quantity_reserved > 0
                || OrderItem::query()->where('ticket_type_id', $existingTicketType->id)->exists()
            ) {
                $existingTicketType->update(['is_active' => false]);

                continue;
            }

            $existingTicketType->delete();
        }
    }

    private function authorizeOwnEvent(Request $request, Event $event): User
    {
        $user = $this->user($request);
        $ownsEvent = $user->organizers()
            ->where('status', 'active')
            ->whereKey($event->organizer_id)
            ->exists();

        abort_unless($ownsEvent, 404);

        return $user;
    }

    private function user(Request $request): User
    {
        $user = $request->user();
        abort_unless($user instanceof User, 401);

        return $user;
    }
}
