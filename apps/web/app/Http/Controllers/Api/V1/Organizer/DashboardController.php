<?php

namespace App\Http\Controllers\Api\V1\Organizer;

use App\Http\Controllers\Controller;
use App\Models\CheckIn;
use App\Models\Event;
use App\Models\Order;
use App\Models\Ticket;
use App\Models\User;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class DashboardController extends Controller
{
    public function __invoke(Request $request): JsonResponse
    {
        $user = $request->user();
        abort_unless($user instanceof User, 401);

        $organizerIds = $user->organizers()->where('status', 'active')->pluck('id');
        $events = Event::query()->whereIn('organizer_id', $organizerIds);

        $orders = Order::query()
            ->where('status', 'paid')
            ->whereHas('event', fn ($query) => $query->whereIn('organizer_id', $organizerIds));
        $todayOrders = (clone $orders)->whereDate('created_at', today());
        $monthOrders = (clone $orders)->whereBetween('created_at', [now()->startOfMonth(), now()->endOfMonth()]);

        return response()->json([
            'organizers' => $user->organizers()
                ->where('status', 'active')
                ->get(['id', 'name', 'slug']),
            'metrics' => [
                'events' => (clone $events)->count(),
                'upcoming_events' => (clone $events)->where('starts_at', '>=', now())->count(),
                'tickets_sold' => Ticket::query()
                    ->whereHas('event', fn ($query) => $query->whereIn('organizer_id', $organizerIds))
                    ->count(),
                'checked_in' => Ticket::query()
                    ->where('status', 'used')
                    ->whereHas('event', fn ($query) => $query->whereIn('organizer_id', $organizerIds))
                    ->count(),
                'paid_orders' => (clone $orders)->count(),
                'ticket_sales_zmw' => (float) (clone $orders)->sum('subtotal'),
                'platform_commission_zmw' => (float) (clone $orders)->sum('platform_commission'),
                'sales_today_zmw' => (float) (clone $todayOrders)->sum('subtotal'),
                'sales_this_month_zmw' => (float) (clone $monthOrders)->sum('subtotal'),
                'check_in_rate' => (function () use ($organizerIds): float {
                    $total = Ticket::query()
                        ->whereHas('event', fn ($query) => $query->whereIn('organizer_id', $organizerIds))
                        ->count();

                    return $total === 0
                        ? 0
                        : round(
                            Ticket::query()
                                ->where('status', 'used')
                                ->whereHas('event', fn ($query) => $query->whereIn('organizer_id', $organizerIds))
                                ->count() / $total * 100,
                            1
                        );
                })(),
            ],
            'recent_events' => (clone $events)
                ->with('ticketTypes:id,event_id,name,price,quantity_total,quantity_sold,quantity_reserved,sales_start_at,sales_end_at,is_active')
                ->withCount(['orders', 'tickets'])
                ->orderByDesc('created_at')
                ->limit(8)
                ->get(['id', 'organizer_id', 'name', 'slug', 'status', 'starts_at'])
                ->map(fn (Event $event): array => [
                    'id' => $event->id,
                    'name' => $event->name,
                    'slug' => $event->slug,
                    'status' => $event->status,
                    'starts_at' => $event->starts_at?->toIso8601String(),
                    'orders' => $event->orders_count,
                    'tickets' => $event->tickets_count,
                    'ticket_types' => $event->ticketTypes->map(fn ($ticketType): array => [
                        'id' => $ticketType->id,
                        'name' => $ticketType->name,
                        'price' => (float) $ticketType->price,
                        'quantity_total' => $ticketType->quantity_total,
                        'quantity_sold' => $ticketType->quantity_sold,
                        'quantity_reserved' => $ticketType->quantity_reserved,
                        'available_quantity' => $ticketType->availableQuantity(),
                        'sales_start_at' => $ticketType->sales_start_at?->toIso8601String(),
                        'sales_end_at' => $ticketType->sales_end_at?->toIso8601String(),
                        'is_active' => $ticketType->is_active,
                    ])->all(),
                ]),
            'recent_check_ins' => CheckIn::query()
                ->whereIn('organizer_id', $organizerIds)
                ->with(['event:id,name', 'ticket:id,ticket_code,holder_name,ticket_type_id', 'ticket.ticketType:id,name'])
                ->latest('scanned_at')
                ->limit(8)
                ->get()
                ->map(fn (CheckIn $checkIn): array => [
                    'result' => $checkIn->result,
                    'reason' => $checkIn->result_reason,
                    'event' => $checkIn->event?->name,
                    'ticket_code' => $checkIn->ticket_code_scanned,
                    'attendee' => $checkIn->ticket?->holder_name,
                    'ticket_type' => $checkIn->ticket?->ticketType?->name,
                    'scanned_by' => $checkIn->scanned_by_name,
                    'scanned_at' => $checkIn->scanned_at?->toIso8601String(),
                ]),
        ]);
    }
}
