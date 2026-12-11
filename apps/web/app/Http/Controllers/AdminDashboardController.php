<?php

namespace App\Http\Controllers;

use App\Models\Event;
use App\Models\Order;
use App\Models\SellerApplication;
use App\Models\Ticket;
use Illuminate\Http\Request;
use Illuminate\View\View;

class AdminDashboardController extends Controller
{
    public function index(Request $request): View
    {
        abort_unless($request->user()?->isAdmin(), 403);

        $paidSalesVolume = Order::query()
            ->where('status', 'paid')
            ->sum('total');

        $metrics = [
            [
                'label' => 'Paid sales volume',
                'value' => 'K'.number_format((float) $paidSalesVolume, 2),
                'detail' => 'Confirmed order value',
            ],
            [
                'label' => 'Paid orders',
                'value' => number_format(Order::query()->where('status', 'paid')->count()),
                'detail' => 'Completed purchases',
            ],
            [
                'label' => 'Tickets issued',
                'value' => number_format(Ticket::query()->count()),
                'detail' => 'Individual admission passes',
            ],
            [
                'label' => 'Checked in',
                'value' => number_format(Ticket::query()->where('status', 'used')->count()),
                'detail' => 'Passes already scanned',
            ],
            [
                'label' => 'Upcoming events',
                'value' => number_format(Event::published()->upcoming()->count()),
                'detail' => 'Published and on sale',
            ],
            [
                'label' => 'Seller applications',
                'value' => number_format(SellerApplication::query()->where('status', 'pending')->count()),
                'detail' => 'Awaiting your review',
            ],
        ];

        $recentOrders = Order::query()
            ->with('event')
            ->withCount('tickets')
            ->latest()
            ->limit(6)
            ->get();

        $pendingApplications = SellerApplication::query()
            ->where('status', 'pending')
            ->latest()
            ->limit(5)
            ->get();

        $upcomingEvents = Event::published()
            ->upcoming()
            ->with('organizer:id,name')
            ->withCount('tickets')
            ->orderBy('starts_at')
            ->limit(5)
            ->get();

        return view('admin.dashboard', compact(
            'metrics',
            'recentOrders',
            'pendingApplications',
            'upcomingEvents',
        ));
    }
}
