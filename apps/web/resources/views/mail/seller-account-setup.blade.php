<h1>Your seller application is approved, {{ $application->applicant_name }}.</h1>

<p>{{ $application->organization_name }} can now use the OTicket organizer workspace.</p>

@if ($setupUrl)
    <p>Use the secure link below within seven days to set your password and activate access.</p>
    <p><a href="{{ $setupUrl }}">Set up seller access</a></p>
@else
    <p>Your application is linked to your existing OTicket account. Sign in to open the organizer workspace.</p>
    <p><a href="{{ route('login') }}">Sign in to OTicket</a></p>
@endif

<p>If you did not submit this application, contact OTicket support.</p>
