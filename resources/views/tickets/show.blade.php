<!DOCTYPE html>
<html>
<head>
    <title>Ticket Details</title>
</head>
<body>

<h1>Ticket Details</h1>

<h3>{{ $ticket->title }}</h3>

<p>Description: {{ $ticket->description }}</p>
<p>Priority: {{ $ticket->priority }}</p>
<p>Status: {{ $ticket->status }}</p>

<hr>

<h2>Activity History</h2>

@forelse($ticket->activities as $activity)
    <p>
        {{ $activity->message }}
        - {{ $activity->created_at }}
    </p>
@empty
    <p>No activities yet.</p>
@endforelse

<hr>

<a href="{{ route('tickets.edit', $ticket) }}">Edit Status</a>
<br>
<a href="{{ route('tickets.index') }}">Back to Tickets</a>

</body>
</html>
```
