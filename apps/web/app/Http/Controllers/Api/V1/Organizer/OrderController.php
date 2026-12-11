<?php

namespace App\Http\Controllers\Api\V1\Organizer;

use App\Http\Controllers\Controller;
use App\Models\Order;
use App\Models\User;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class OrderController extends Controller
{
    public function index(Request $request): JsonResponse
    {
        $user = $this->user($request);
        $organizerIds = $user->organizers()->where('status', 'active')->pluck('id');
        $filters = $request->validate([
            'event_id' => ['sometimes', 'integer'],
            'status' => ['sometimes', 'string', 'max:40'],
            'from' => ['sometimes', 'date'],
            'to' => ['sometimes', 'date', 'after_or_equal:from'],
        ]);

        $orders = Order::query()
            ->whereHas('event', fn ($query) => $query->whereIn('organizer_id', $organizerIds))
            ->with(['event:id,name', 'user:id,name,email'])
            ->withCount('tickets')
            ->when(isset($filters['event_id']), fn ($query) => $query->where('event_id', $filters['event_id']))
            ->when(isset($filters['status']), fn ($query) => $query->where('status', $filters['status']))
            ->when(isset($filters['from']), fn ($query) => $query->whereDate('created_at', '>=', $filters['from']))
            ->when(isset($filters['to']), fn ($query) => $query->whereDate('created_at', '<=', $filters['to']))
            ->latest()
            ->paginate(25);

        $orders->getCollection()->transform(fn (Order $order): array => [
            'id' => $order->id,
            'event_id' => $order->event_id,
            'order_number' => $order->order_number,
            'event' => $order->event?->name,
            'buyer_name' => $order->buyer_name ?? $order->user?->name,
            'buyer_email' => $order->buyer_email ?? $order->user?->email,
            'tickets' => $order->tickets_count,
            'subtotal_zmw' => (float) $order->subtotal,
            'platform_commission_zmw' => (float) $order->platform_commission,
            'total_zmw' => (float) $order->total,
            'status' => $order->status,
            'created_at' => $order->created_at?->toIso8601String(),
        ]);

        return response()->json($orders);
    }

    public function show(Request $request, Order $order): JsonResponse
    {
        $user = $this->user($request);
        $owned = $user->organizers()
            ->where('status', 'active')
            ->whereKey($order->event?->organizer_id)
            ->exists();

        abort_unless($owned, 404);

        $order->load([
            'event:id,name,organizer_id',
            'user:id,name,email',
            'items.ticketType:id,name',
            'tickets:id,order_item_id,ticket_code,holder_name,status,ticket_type_id',
            'tickets.ticketType:id,name',
        ]);

        return response()->json(['data' => $order]);
    }

    private function user(Request $request): User
    {
        $user = $request->user();
        abort_unless($user instanceof User, 401);

        return $user;
    }
}
