<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Student Details</title>
</head>
<body>
    <h1>{{ $student->name }}</h1>

    @if (session('success'))
        <p style="color: green;">{{ session('success') }}</p>
    @endif

    <p>Email: {{ $student->email }}</p>
    <p>Phone: {{ $student->phone }}</p>
    <p>Address: {{ $student->address ?? '-' }}</p>
    <p>Date of Birth: {{ $student->date_of_birth ?? '-' }}</p>

    <a href="/students/{{ $student->id }}/edit">Edit</a>
    <a href="/students">Back to list</a>
</body>
</html>