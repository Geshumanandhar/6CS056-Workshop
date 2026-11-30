<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Students</title>
</head>
<body>
    <h1>Students</h1>

    @if (session('success'))
        <p style="color: green;">{{ session('success') }}</p>
    @endif

    <p><a href="/students/create">Add Student</a></p>

    @forelse ($students as $student)
        <div>
            <strong>{{ $student->name }}</strong> ({{ $student->email }})
            <a href="/students/{{ $student->id }}">View</a>
            <a href="/students/{{ $student->id }}/edit">Edit</a>
            <form action="/students/{{ $student->id }}" method="POST"
                  style="display: inline;"
                  onsubmit="return confirm('Delete this student?');">
                @csrf
                @method('DELETE')
                <button type="submit">Delete</button>
            </form>
        </div>
    @empty
        <p>No students found.</p>
    @endforelse
</body>
</html>