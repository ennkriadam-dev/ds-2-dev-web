<!DOCTYPE html>
<html>
<head>
    <title>HelpDesk - Tickets</title>
</head>
<body>

<h1>HelpDesk Express - Tickets</h1>

@if(session('success'))
    <p style="color: green">{{ session('success') }}</p>
@endif

<a href="{{ route('tickets.create') }}">Create New Ticket</a>

<table border="1" cellpadding="10">
    <tr>
        <th>ID</th>
        <th>Title</th>
        <th>Priority</th>
        <th>Status</th>
        <th>Actions</th>
    </tr>

    @foreach($tickets as $ticket)
        <tr>
            <td>{{ $ticket->id }}</td>
            <td>{{ $ticket->title }}</td>
            <td>{{ $ticket->priority }}</td>
            <td>{{ $ticket->status }}</td>
            <td>
                <a href="{{ route('tickets.show', $ticket) }}">Details</a>
                |
                <a href="{{ route('tickets.edit', $ticket) }}">Edit</a>
                |
                <form action="{{ route('tickets.destroy', $ticket) }}" method="POST" style="display:inline">
                    @csrf
                    @method('DELETE')
                    <button type="submit">Delete</button>
                </form>
            </td>
        </tr>
    @endforeach
</table>

</body>
</html>
```
