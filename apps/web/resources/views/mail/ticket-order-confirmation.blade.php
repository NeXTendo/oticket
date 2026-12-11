<!doctype html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Your OTicket tickets</title>
</head>
<body style="margin:0; padding:24px 12px; background:#f7f5f0; color:#1f1f1d; font-family:Arial,Helvetica,sans-serif;">
    <table role="presentation" width="100%" cellpadding="0" cellspacing="0" style="border-collapse:collapse;">
        <tr>
            <td align="center">
                <table role="presentation" width="600" cellpadding="0" cellspacing="0" style="width:100%; max-width:600px; border-collapse:collapse;">
                    <tr>
                        <td style="padding:8px 4px 22px; color:#1f1f1d; font-size:20px; font-weight:800; letter-spacing:2px;">
                            OTICKET
                        </td>
                    </tr>
                    <tr>
                        <td style="padding:24px; background:#ffffff; border:1px solid #ded9cf; border-radius:14px;">
                            <p style="margin:0 0 8px; color:#3f6b4a; font-size:11px; font-weight:700; letter-spacing:1px; text-transform:uppercase;">
                                Payment confirmed
                            </p>
                            <h1 style="margin:0 0 10px; font-size:26px; line-height:1.2;">
                                Your tickets are ready, {{ $order->buyer_name ?? $order->user?->name ?? 'there' }}.
                            </h1>
                            <p style="margin:0; color:#6f6d68; font-size:14px; line-height:1.6;">
                                All {{ $order->tickets->count() }} {{ \Illuminate\Support\Str::plural('ticket', $order->tickets->count()) }} for
                                <strong style="color:#1f1f1d;">{{ $order->event->name }}</strong>
                                are included below. Keep this email and present each ticket’s QR code at the gate.
                            </p>
                            <p style="margin:14px 0 0; color:#6f6d68; font-size:12px;">
                                Order reference:
                                <strong style="color:#1f1f1d; font-family:monospace;">{{ $order->order_number }}</strong>
                            </p>
                        </td>
                    </tr>

                    @foreach ($order->tickets as $index => $ticket)
                        @php
                            $qrContentId = $message->embedData(
                                $ticket->qrCodeSvgData(),
                                $ticket->ticket_code.'.svg',
                                'image/svg+xml',
                            );
                        @endphp
                        <tr>
                            <td style="padding-top:16px;">
                                <table role="presentation" width="100%" cellpadding="0" cellspacing="0" style="border-collapse:collapse; background:#ffffff; border:1px solid #d9d3c9; border-radius:14px; overflow:hidden;">
                                    <tr>
                                        <td colspan="2" style="padding:14px 18px; background:#f1ebe1; border-bottom:1px dashed #c9c0b4;">
                                            <span style="color:#6f6d68; font-size:10px; font-weight:700; letter-spacing:1px;">
                                                PASS {{ $index + 1 }} OF {{ $order->tickets->count() }}
                                            </span>
                                            <span style="float:right; color:#3f6b4a; font-size:10px; font-weight:700; letter-spacing:1px;">
                                                OTicket · ADMISSION
                                            </span>
                                        </td>
                                    </tr>
                                    <tr>
                                        <td style="padding:20px 18px; vertical-align:top;">
                                            <p style="margin:0 0 7px; color:#6f6d68; font-size:10px; font-weight:700; letter-spacing:1px; text-transform:uppercase;">
                                                {{ $order->event->category_label }} · {{ $ticket->ticketType->name }}
                                            </p>
                                            <h2 style="margin:0 0 14px; font-size:20px; line-height:1.25;">
                                                {{ $order->event->name }}
                                            </h2>
                                            <p style="margin:0 0 6px; color:#6f6d68; font-size:12px;">
                                                {{ $order->event->starts_at->format('D, d M Y · H:i') }} CAT
                                            </p>
                                            <p style="margin:0 0 14px; color:#6f6d68; font-size:12px;">
                                                {{ $order->event->venue_name }}
                                            </p>
                                            <p style="margin:0; color:#1f1f1d; font-size:12px;">
                                                Attendee: <strong>{{ $ticket->holder_name ?? $order->buyer_name ?? $order->user?->name }}</strong>
                                            </p>
                                        </td>
                                        <td align="center" width="176" style="width:176px; padding:18px; vertical-align:middle;">
                                            <img src="{{ $qrContentId }}"
                                                 alt="Scannable QR code for ticket {{ $ticket->ticket_code }}"
                                                 width="140"
                                                 height="140"
                                                 style="display:block; width:140px; height:140px; border:0;">
                                            <p style="margin:10px 0 0; color:#6f6d68; font-size:9px; font-weight:700; letter-spacing:1px; text-transform:uppercase;">
                                                Gate admission code
                                            </p>
                                            <p style="margin:4px 0 0; color:#1f1f1d; font-family:monospace; font-size:13px; font-weight:700; letter-spacing:1px;">
                                                {{ $ticket->ticket_code }}
                                            </p>
                                        </td>
                                    </tr>
                                    <tr>
                                        <td colspan="2" style="padding:12px 18px; background:#faf9f5; border-top:1px dashed #d9d3c9; color:#6f6d68; font-size:11px;">
                                            Each ticket admits one person and can be scanned only once.
                                        </td>
                                    </tr>
                                </table>
                            </td>
                        </tr>
                    @endforeach

                    <tr>
                        <td style="padding:22px 4px 8px; color:#6f6d68; font-size:11px; line-height:1.6;">
                            If you cannot see a QR image, use the gate admission code printed on that ticket. OTicket will never ask for your Mobile Money PIN.
                        </td>
                    </tr>
                </table>
            </td>
        </tr>
    </table>
</body>
</html>
