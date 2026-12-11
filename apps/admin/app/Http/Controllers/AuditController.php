<?php

namespace App\Http\Controllers;

use App\Services\OTicketApi;
use Illuminate\Http\Request;
use Illuminate\View\View;

class AuditController extends Controller
{
    public function index(Request $request, OTicketApi $api): View
    {
        $filters = $request->validate([
            'action' => ['sometimes', 'string', 'max:120'],
            'from' => ['sometimes', 'date'],
            'to' => ['sometimes', 'date', 'after_or_equal:from'],
        ]);
        $logs = $api->get('/admin/audit-logs', $filters)->throw()->json();

        return view('admin.audit', [
            'logs' => $logs['data'] ?? [],
            'filters' => $filters,
        ]);
    }
}
