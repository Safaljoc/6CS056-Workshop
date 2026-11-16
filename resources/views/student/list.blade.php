<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Students</title>
</head>
<body>
    <h1>Students</h1>

    @if(session('success'))
        <p role="status">{{ session('success') }}</p>
    @endif

    <p>
        <a href="{{ route('students.create') }}">Create Student</a>
    </p>
    |
<a href="{{ route('courses.index') }}">Courses</a>
    <div style="overflow-x: auto;">
        <table border="1" cellpadding="10" cellspacing="0">
            <thead>
                <tr>
                    <th scope="col">ID</th>
                    <th scope="col">Name</th>
                    <th scope="col">Email</th>
                    <th scope="col">Phone</th>
                    <th scope="col">Actions</th>
                </tr>
            </thead>
            <tbody>
                @forelse($students as $student)
                    <tr>
                        <td>{{ $student->id }}</td>
                        <td>{{ $student->name }}</td>
                        <td>{{ $student->email }}</td>
                        <td>{{ $student->phone }}</td>
                        <td>
    <a href="{{ route('students.show', $student->id) }}">View</a>

    <a href="{{ route('students.edit', $student->id) }}">Edit</a>

    <form action="{{ route('students.destroy', $student->id) }}"
          method="POST"
          style="display: inline;"
          onsubmit="return confirm('Delete this student permanently?');">
        @csrf
        @method('DELETE')

        <button type="submit">Delete</button>
    </form>
</td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="5">No students found.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</body>
</html>