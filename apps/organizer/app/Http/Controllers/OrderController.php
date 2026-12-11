<?php

namespace App\Http\Controllers;

use App\Services\OTicketApi;
use Illuminate\Http\Request;
use Illuminate\View\View;

class OrderController extends Controller
{
    public function index(Request $request, OTicketApi $api): View
    {
        $filters = $request->only(['status', 'event_id', 'from', 'to', 'page']);
        $orders = $api->get('/organizer/orders', array_filter($filters, fn ($value) => $value !== null && $value !== ''))
            ->throw()
            ->json();
        $eventResponse = $api->get('/organizer/events')->throw()->json();

        return view('organizer.orders', [
            'orders' => $orders['data'] ?? [],
            'events' => $eventResponse['data'] ?? [],
            'filters' => $filters,
        ]);
    }

    public function show(string $order, OTicketApi $api): View
    {
        $response = $api->get('/organizer/orders/'.$order)->throw()->json();

        return view('organizer.order-show', ['order' => $response['data']]);
    }
}
