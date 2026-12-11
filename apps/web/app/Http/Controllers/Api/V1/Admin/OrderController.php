<?php

namespace App\Http\Controllers\Api\V1\Admin;

use App\Http\Controllers\Controller;
use App\Models\Order;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class OrderController extends Controller
{
    public function index(Request $request): JsonResponse
    {
        $filters = $request->validate([
            'status' => ['sometimes', 'string', 'max:40'],
            'event_id' => ['sometimes', 'integer', 'exists:events,id'],
            'from' => ['sometimes', 'date'],
            'to' => ['sometimes', 'date', 'after_or_equal:from'],
        ]);

        $orders = Order::query()
            ->with(['event:id,name', 'user:id,name,email'])
            ->withCount('tickets')
            ->when(isset($filters['status']), fn ($query) => $query->where('status', $filters['status']))
            ->when(isset($filters['event_id']), fn ($query) => $query->where('event_id', $filters['event_id']))
            ->when(isset($filters['from']), fn ($query) => $query->whereDate('created_at', '>=', $filters['from']))
            ->when(isset($filters['to']), fn ($query) => $query->whereDate('created_at', '<=', $filters['to']))
            ->latest()
            ->paginate(25);

        return response()->json($orders);
    }

    public function show(Order $order): JsonResponse
    {
        $order->load([
            'event:id,name,organizer_id',
            'user:id,name,email',
            'items.ticketType:id,name',
            'tickets:id,order_item_id,ticket_code,holder_name,status',
            'payments:id,order_id,provider,provider_reference,method,amount,currency,status,paid_at',
        ]);

        return response()->json(['data' => $order]);
    }
}
