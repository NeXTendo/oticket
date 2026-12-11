<?php

namespace App\Http\Controllers;

use App\Services\OTicketApi;
use Illuminate\View\View;

class DashboardController extends Controller
{
    public function __invoke(OTicketApi $api): View
    {
        $dashboard = $api->get('/organizer/dashboard')->throw()->json();

        return view('organizer.dashboard', $dashboard);
    }
}
