<?php

namespace App\Http\Controllers\Api\V1\Admin;

use App\Http\Controllers\Controller;
use App\Models\Event;
use App\Models\User;
use App\Services\AuditLogger;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;

class EventController extends Controller
{
    public function index(): JsonResponse
    {
        $events = Event::query()
            ->with('organizer:id,name')
            ->withCount(['orders', 'tickets'])
            ->orderByDesc('created_at')
            ->paginate(25);

        return response()->json($events);
    }

    public function store(Request $request, AuditLogger $auditLogger): JsonResponse
    {
        $data = $request->validate([
            'organizer_id' => ['required', 'integer', 'exists:organizers,id'],
            'name' => ['required', 'string', 'max:200'],
            'description' => ['nullable', 'string'],
            'category' => ['required', 'string', 'max:50'],
            'venue_name' => ['required', 'string', 'max:200'],
            'venue_address' => ['nullable', 'string', 'max:300'],
            'venue_lat' => ['nullable', 'numeric', 'between:-90,90'],
            'venue_lng' => ['nullable', 'numeric', 'between:-180,180'],
            'starts_at' => ['required', 'date'],
            'ends_at' => ['nullable', 'date', 'after:starts_at'],
            'status' => ['required', Rule::in(['draft', 'published', 'cancelled'])],
            'scanner_limit' => ['nullable', 'integer', 'min:1'],
            'ticket_types' => [Rule::requiredIf($request->input('status') === 'published'), 'array', 'min:1'],
            'ticket_types.*.name' => ['required', 'string', 'max:100'],
            'ticket_types.*.description' => ['nullable', 'string', 'max:255'],
            'ticket_types.*.price' => ['required', 'numeric', 'min:0'],
            'ticket_types.*.quantity_total' => ['required', 'integer', 'min:1'],
            'ticket_types.*.max_per_order' => ['nullable', 'integer', 'min:1', 'max:100'],
        ]);

        $event = DB::transaction(function () use ($data, $request, $auditLogger): Event {
            $slug = Str::slug($data['name']);
            if (Event::query()->where('slug', $slug)->exists()) {
                $slug .= '-'.Str::lower(Str::random(6));
            }

            $ticketTypes = $data['ticket_types'] ?? [];
            unset($data['ticket_types']);

            $event = Event::query()->create([...$data, 'slug' => $slug]);

            foreach ($ticketTypes as $ticketType) {
                $event->ticketTypes()->create([
                    'name' => $ticketType['name'],
                    'description' => $ticketType['description'] ?? null,
                    'price' => $ticketType['price'],
                    'quantity_total' => $ticketType['quantity_total'],
                    'quantity_sold' => 0,
                    'quantity_reserved' => 0,
                    'max_per_order' => $ticketType['max_per_order'] ?? 10,
                    'is_active' => true,
                ]);
            }

            $auditLogger->record($request, $this->admin($request), 'event.created', $event, [
                'name' => $event->name,
                'status' => $event->status,
                'organizer_id' => $event->organizer_id,
                'ticket_types_count' => count($ticketTypes),
            ]);

            return $event;
        });

        return response()->json([
            'data' => $event->load(['organizer:id,name', 'ticketTypes']),
        ], 201);
    }

    public function show(Event $event): JsonResponse
    {
        return response()->json([
            'data' => $event->load(['organizer:id,name', 'ticketTypes']),
            'orders_count' => $event->orders()->count(),
            'tickets_issued' => $event->tickets()->count(),
        ]);
    }

    public function update(Request $request, Event $event, AuditLogger $auditLogger): JsonResponse
    {
        $data = $request->validate([
            'organizer_id' => ['sometimes', 'integer', 'exists:organizers,id'],
            'name' => ['sometimes', 'required', 'string', 'max:200'],
            'description' => ['sometimes', 'nullable', 'string'],
            'category' => ['sometimes', 'required', 'string', 'max:50'],
            'venue_name' => ['sometimes', 'required', 'string', 'max:200'],
            'venue_address' => ['sometimes', 'nullable', 'string', 'max:300'],
            'venue_lat' => ['sometimes', 'nullable', 'numeric', 'between:-90,90'],
            'venue_lng' => ['sometimes', 'nullable', 'numeric', 'between:-180,180'],
            'starts_at' => ['sometimes', 'required', 'date'],
            'ends_at' => ['sometimes', 'nullable', 'date'],
            'status' => ['sometimes', Rule::in(['draft', 'published', 'cancelled'])],
            'scanner_limit' => ['sometimes', 'nullable', 'integer', 'min:1'],
        ]);

        if (array_key_exists('ends_at', $data) && $data['ends_at'] !== null) {
            $request->validate([
                'ends_at' => ['after:'.($data['starts_at'] ?? $event->starts_at->toDateTimeString())],
            ]);
        }

        if (($data['status'] ?? $event->status) === 'published') {
            abort_unless(
                $event->ticketTypes()->where('is_active', true)->exists(),
                422,
                'Add an active ticket type before publishing this event.'
            );
        }

        $before = $event->only(['name', 'status', 'category', 'organizer_id']);
        DB::transaction(function () use ($event, $data, $request, $auditLogger, $before): void {
            $event->fill($data)->save();

            $auditLogger->record($request, $this->admin($request), 'event.updated', $event, [
                'before' => $before,
                'after' => $event->only(['name', 'status', 'category', 'organizer_id']),
            ]);
        });

        return response()->json(['data' => $event->fresh()->load('organizer:id,name')]);
    }

    public function destroy(Request $request, Event $event, AuditLogger $auditLogger): JsonResponse
    {
        abort_if($event->orders()->exists() || $event->tickets()->exists(), 409, 'Events with sales cannot be deleted.');

        DB::transaction(function () use ($request, $event, $auditLogger): void {
            $auditLogger->record($request, $this->admin($request), 'event.deleted', $event, [
                'name' => $event->name,
                'status' => $event->status,
            ]);
            $event->delete();
        });

        return response()->json([], 204);
    }

    private function admin(Request $request): User
    {
        $user = $request->user();
        abort_unless($user instanceof User, 401);

        return $user;
    }
}
