<?php

namespace App\Mail;

use App\Models\SellerApplication;
use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Mail\Mailables\Envelope;
use Illuminate\Queue\SerializesModels;

class SellerAccountSetup extends Mailable
{
    use Queueable, SerializesModels;

    public function __construct(public SellerApplication $application, public ?string $setupUrl) {}

    /**
     * Get the message envelope.
     */
    public function envelope(): Envelope
    {
        return new Envelope(
            subject: 'Your OTicket seller application has been approved',
        );
    }

    /**
     * Get the message content definition.
     */
    public function content(): Content
    {
        return new Content(
            view: 'mail.seller-account-setup',
            with: [
                'application' => $this->application,
                'setupUrl' => $this->setupUrl,
            ],
        );
    }
}
