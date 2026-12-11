<?php

namespace App\Http\Controllers\Api\V1\Admin;

use App\Http\Controllers\Controller;
use App\Models\Order;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class FinanceController extends Controller
{
    public function __invoke(Request $request): JsonResponse
    {
        $filters = $request->validate([
            'from' => ['sometimes', 'date'],
            'to' => ['sometimes', 'date', 'after_or_equal:from'],
        ]);

        $paidOrders = Order::query()
            ->where('status', 'paid')
            ->when(isset($filters['from']), fn ($query) => $query->whereDate('created_at', '>=', $filters['from']))
            ->when(isset($filters['to']), fn ($query) => $query->whereDate('created_at', '<=', $filters['to']));

        $ticketSales = (float) (clone $paidOrders)->sum('subtotal');
        $commission = (float) (clone $paidOrders)->sum('platform_commission');

        $totals = [
            'paid_orders' => (clone $paidOrders)->count(),
            'customer_collections_zmw' => (float) (clone $paidOrders)->sum('total'),
            'ticket_sales_zmw' => $ticketSales,
            'processing_fees_zmw' => (float) (clone $paidOrders)->sum('processing_fee'),
            'platform_commission_zmw' => $commission,
            'organizer_amount_before_payout_zmw' => $ticketSales - $commission,
        ];

        $daily = (clone $paidOrders)
            ->selectRaw('DATE(created_at) as date, COUNT(*) as paid_orders, SUM(total) as customer_collections_zmw, SUM(platform_commission) as platform_commission_zmw')
            ->groupByRaw('DATE(created_at)')
            ->orderBy('date')
            ->get();

        return response()->json([
            'currency' => 'ZMW',
            'period' => [
                'from' => $filters['from'] ?? null,
                'to' => $filters['to'] ?? null,
            ],
            'totals' => $totals,
            'daily' => $daily,
            'accounting_note' => 'Totals are based on paid orders. Refunds and payouts are not yet represented in a settlement ledger.',
        ]);
    }
}
