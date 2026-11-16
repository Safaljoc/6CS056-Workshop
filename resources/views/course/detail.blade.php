<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Course Details</title>
</head>
<body>
    <h1>Course Details</h1>

    @if(session('success'))
        <p role="status">{{ session('success') }}</p>
    @endif

    <dl>
        <dt>ID</dt>
        <dd>{{ $course->id }}</dd>

        <dt>Name</dt>
        <dd>{{ $course->name }}</dd>

        <dt>Description</dt>
        <dd style="white-space: pre-wrap;">{{ $course->description }}</dd>

        <dt>Duration</dt>
        <dd>{{ $course->duration }} weeks</dd>

        <dt>Fee</dt>
        <dd>{{ number_format($course->fee, 2) }}</dd>

        <dt>Difficulty</dt>
        <dd>{{ $course->difficulty }}</dd>

        <dt>Status</dt>
        <dd>{{ $course->is_active ? 'Active' : 'Inactive' }}</dd>
    </dl>
    <p>
    <a href="{{ route('courses.edit', $course->id) }}">Edit Course</a>
</p>
    <a href="{{ route('courses.index') }}">Back to Courses</a>
</body>
</html>