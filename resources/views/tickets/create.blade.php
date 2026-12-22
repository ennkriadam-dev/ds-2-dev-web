<!DOCTYPE html>
<html>
<head>
    <title>Create Ticket</title>
</head>
<body>

<h1>Create New Ticket</h1>

<form action="{{ route('tickets.store') }}" method="POST">
    @csrf

    <label>Title:</label>
    <input type="text" name="title" value="{{ old('title') }}">
    @error('title')
    <p style="color:red">{{ $message }}</p>
    @enderror

    <br><br>

    <label>Description:</label>
    <textarea name="description">{{ old('description') }}</textarea>
    @error('description')
    <p style="color:red">{{ $message }}</p>
    @enderror

    <br><br>

    <label>Priority:</label>
    <select name="priority">
        <option value="low">Low</option>
        <option value="normal">Normal</option>
        <option value="high">High</option>
    </select>
    @error('priority')
    <p style="color:red">{{ $message }}</p>
    @enderror

    <br><br>

    <button type="submit">Create Ticket</button>
</form>

<a href="{{ route('tickets.index') }}">Back to Tickets</a>

</body>
</html>
```
