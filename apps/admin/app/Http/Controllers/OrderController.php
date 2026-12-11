<?php

namespace App\Http\Controllers;

use App\Services\OTicketApi;
use Illuminate\Http\Request;
use Illuminate\View\View;

class OrderController extends Controller
{
    public function index(Request $request, OTicketApi $api): View
    {
        $filters = $request->only(['status', 'from', 'to']);
        $orders = $api->get('/admin/orders', array_filter($filters, fn ($value) => $value !== null && $value !== ''))
            ->throw()
            ->json();

        return view('admin.orders', [
            'orders' => $orders['data'] ?? [],
            'filters' => $filters,
        ]);
    }
}
