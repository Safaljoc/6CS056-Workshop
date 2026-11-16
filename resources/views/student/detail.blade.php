<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Student Details</title>
</head>
<body>
    <h1>Student Details</h1>

    @if(session('success'))
        <p role="status">{{ session('success') }}</p>
    @endif

    <dl>
        <dt>ID</dt>
        <dd>{{ $student->id }}</dd>

        <dt>Name</dt>
        <dd>{{ $student->name }}</dd>

        <dt>Email</dt>
        <dd>{{ $student->email }}</dd>

        <dt>Phone</dt>
        <dd>{{ $student->phone }}</dd>

        <dt>Address</dt>
        <dd>{{ $student->address ?: 'Not provided' }}</dd>

        <dt>Date of birth</dt>
        <dd>{{ $student->date_of_birth ?: 'Not provided' }}</dd>
    </dl>

    <a href="{{ route('students.index') }}">Back to Students</a>
    <p>
    <a href="{{ route('students.edit', $student->id) }}">Edit Student</a>
</p>
</body>
</html>