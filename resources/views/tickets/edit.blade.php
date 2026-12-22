<!DOCTYPE html>
<html>
<head>
    <title>Edit Ticket</title>
</head>
<body>

<h1>Update Ticket Status</h1>

<p>Ticket: {{ $ticket->title }}</p>

<form action="{{ route('tickets.update', $ticket) }}" method="POST">
    @csrf
    @method('PUT')

    <label>Status:</label>

    <select name="status">
        <option value="new" {{ $ticket->status == 'new' ? 'selected' : '' }}>New</option>
        <option value="in_progress" {{ $ticket->status == 'in_progress' ? 'selected' : '' }}>In Progress</option>
        <option value="resolved" {{ $ticket->status == 'resolved' ? 'selected' : '' }}>Resolved</option>
    </select>

    @error('status')
    <p style="color:red">{{ $message }}</p>
    @enderror

    <br><br>

    <button type="submit">Update Status</button>
</form>

<a href="{{ route('tickets.show', $ticket) }}">Back to Details</a>

</body>
</html>
```
