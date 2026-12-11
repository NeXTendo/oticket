OTICKET TICKETS

Payment confirmed for {{ $order->event->name }}.
Order reference: {{ $order->order_number }}
{{ $order->tickets->count() }} {{ \Illuminate\Support\Str::plural('ticket', $order->tickets->count()) }} are included in this email.

@foreach ($order->tickets as $index => $ticket)
PASS {{ $index + 1 }} OF {{ $order->tickets->count() }}
{{ $ticket->ticketType->name }} · {{ $order->event->name }}
Date: {{ $order->event->starts_at->format('D, d M Y · H:i') }} CAT
Venue: {{ $order->event->venue_name }}
Attendee: {{ $ticket->holder_name ?? $order->buyer_name ?? $order->user?->name }}
Gate admission code: {{ $ticket->ticket_code }}

@endforeach
Each ticket admits one person and can be scanned only once. If a QR image is not visible in your email, show the printed gate admission code to event staff.
