<?php

namespace App\Http\Controllers\Api\V1\Admin;

use App\Http\Controllers\Controller;
use App\Models\Event;
use App\Models\Order;
use App\Models\SellerApplication;
use App\Models\Ticket;
use App\Models\User;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class DashboardController extends Controller
{
    public function __invoke(Request $request): JsonResponse
    {
        $paidOrders = Order::query()->where('status', 'paid');

        return response()->json([
            'metrics' => [
                'paid_sales_volume_zmw' => (float) (clone $paidOrders)->sum('total'),
                'paid_orders' => (clone $paidOrders)->count(),
                'tickets_issued' => Ticket::query()->count(),
                'tickets_checked_in' => Ticket::query()->where('status', 'used')->count(),
                'upcoming_events' => Event::published()->upcoming()->count(),
                'pending_seller_applications' => SellerApplication::query()
                    ->where('status', 'pending')
                    ->count(),
            ],
            'recent_orders' => Order::query()
                ->with('event:id,name')
                ->withCount('tickets')
                ->latest()
                ->limit(8)
                ->get()
                ->map(fn (Order $order): array => [
                    'order_number' => $order->order_number,
                    'buyer_name' => $order->buyer_name ?? $order->user?->name,
                    'event' => $order->event?->name,
                    'tickets' => $order->tickets_count,
                    'total_zmw' => (float) $order->total,
                    'status' => $order->status,
                    'created_at' => $order->created_at?->toIso8601String(),
                ]),
            'upcoming_events' => Event::published()
                ->upcoming()
                ->with('organizer:id,name')
                ->withCount('tickets')
                ->orderBy('starts_at')
                ->limit(8)
                ->get()
                ->map(fn (Event $event): array => [
                    'id' => $event->id,
                    'name' => $event->name,
                    'slug' => $event->slug,
                    'organizer' => $event->organizer?->name,
                    'starts_at' => $event->starts_at?->toIso8601String(),
                    'tickets_issued' => $event->tickets_count,
                ]),
            'admin' => $request->user() instanceof User
                ? ['name' => $request->user()->name, 'email' => $request->user()->email]
                : null,
        ]);
    }
}
