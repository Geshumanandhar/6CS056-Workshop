<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Add Student</title>
</head>
<body>
    <h1>Add Student</h1>

    @if ($errors->any())
        <ul style="color: red;">
            @foreach ($errors->all() as $error)
                <li>{{ $error }}</li>
            @endforeach
        </ul>
    @endif

    <form action="/students" method="POST">
        @csrf

        <p>
            <label>Name</label><br>
            <input type="text" name="name" value="{{ old('name') }}">
        </p>
        <p>
            <label>Email</label><br>
            <input type="email" name="email" value="{{ old('email') }}">
        </p>
        <p>
            <label>Phone</label><br>
            <input type="text" name="phone" value="{{ old('phone') }}">
        </p>
        <p>
            <label>Address</label><br>
            <textarea name="address">{{ old('address') }}</textarea>
        </p>
        <p>
            <label>Date of Birth</label><br>
            <input type="date" name="date_of_birth" value="{{ old('date_of_birth') }}">
        </p>

        <button type="submit">Save</button>
        <a href="/students">Cancel</a>
    </form>
</body>
</html>