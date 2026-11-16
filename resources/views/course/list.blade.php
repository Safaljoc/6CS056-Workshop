<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Courses</title>
</head>
<body>
    <h1>Courses</h1>

    @if(session('success'))
        <p role="status">{{ session('success') }}</p>
    @endif

    <p>
        <a href="{{ route('courses.create') }}">Create Course</a>
        |
        <a href="{{ route('students.index') }}">Students</a>
    </p>

    <div style="overflow-x: auto;">
        <table border="1" cellpadding="10" cellspacing="0">
            <thead>
                <tr>
                    <th scope="col">ID</th>
                    <th scope="col">Name</th>
                    <th scope="col">Weeks</th>
                    <th scope="col">Fee</th>
                    <th scope="col">Difficulty</th>
                    <th scope="col">Status</th>
                    <th scope="col">Actions</th>
                </tr>
            </thead>
            <tbody>
                @forelse($courses as $course)
                    <tr>
                        <td>{{ $course->id }}</td>
                        <td>{{ $course->name }}</td>
                        <td>{{ $course->duration }}</td>
                        <td>{{ number_format($course->fee, 2) }}</td>
                        <td>{{ $course->difficulty }}</td>
                        <td>{{ $course->is_active ? 'Active' : 'Inactive' }}</td>
                        <td>
    <a href="{{ route('courses.show', $course->id) }}">View</a>

    <a href="{{ route('courses.edit', $course->id) }}">Edit</a>

    <form action="{{ route('courses.destroy', $course->id) }}"
          method="POST"
          style="display: inline;"
          onsubmit="return confirm('Delete this course permanently?');">
        @csrf
        @method('DELETE')

        <button type="submit">Delete</button>
    </form>
</td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="7">No courses found.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</body>
</html>