<?php

namespace App\Http\Controllers;

use App\Services\OTicketApi;
use Illuminate\Http\Request;
use Illuminate\View\View;

class FinanceController extends Controller
{
    public function index(Request $request, OTicketApi $api): View
    {
        $filters = $request->validate([
            'from' => ['sometimes', 'date'],
            'to' => ['sometimes', 'date', 'after_or_equal:from'],
        ]);
        $finance = $api->get('/admin/finance/summary', $filters)->throw()->json();

        return view('admin.finance', ['finance' => $finance, 'filters' => $filters]);
    }
}
