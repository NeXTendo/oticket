<?php

namespace App\Http\Controllers;

use App\Services\OTicketApi;
use Illuminate\Http\Client\ConnectionException;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;

class SellerApplicationController extends Controller
{
    public function index(OTicketApi $api): View
    {
        $applications = $api->get('/admin/seller-applications')->throw()->json();

        return view('admin.seller-applications', [
            'applications' => $applications['data'] ?? [],
        ]);
    }

    public function approve(int $sellerApplication, OTicketApi $api): RedirectResponse
    {
        return $this->forwardAction(
            fn () => $api->post('/admin/seller-applications/'.$sellerApplication.'/approve'),
            'Could not approve the seller application.',
        );
    }

    public function resendSetup(int $sellerApplication, OTicketApi $api): RedirectResponse
    {
        return $this->forwardAction(
            fn () => $api->post('/admin/seller-applications/'.$sellerApplication.'/resend-setup'),
            'Could not resend the account setup link.',
        );
    }

    public function reject(int $sellerApplication, OTicketApi $api): RedirectResponse
    {
        return $this->forwardAction(
            fn () => $api->post('/admin/seller-applications/'.$sellerApplication.'/reject'),
            'Could not reject the seller application.',
        );
    }

    private function forwardAction(callable $callback, string $fallbackError): RedirectResponse
    {
        try {
            $response = $callback();
        } catch (ConnectionException $exception) {
            report($exception);

            return back()->withErrors(['application' => 'The OTicket backend is unavailable. Try again shortly.']);
        }

        if ($response->unprocessableEntity() || $response->status() === 409) {
            $errors = $response->json('errors', []);
            $message = $response->json('message');

            if ($errors !== []) {
                return back()->withErrors($errors);
            }

            return back()->withErrors(['application' => is_string($message) ? $message : $fallbackError]);
        }

        abort_unless($response->successful(), 502, $fallbackError);

        return redirect()
            ->route('seller-applications.index')
            ->with('status', $response->json('message', 'Seller application updated.'));
    }
}
