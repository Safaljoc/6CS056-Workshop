<x-layouts.app title="Course Details">
    <h1>Course Details</h1>

    <dl>
        <dt>ID</dt>
        <dd>{{ $course->id }}</dd>

        <dt>Name</dt>
        <dd>{{ $course->name }}</dd>

        <dt>Description</dt>
        <dd>{{ $course->description }}</dd>

        <dt>Duration</dt>
        <dd>{{ $course->duration }} weeks</dd>

        <dt>Fee</dt>
        <dd>{{ number_format($course->fee, 2) }}</dd>

        <dt>Difficulty</dt>
        <dd>{{ $course->difficulty }}</dd>

        <dt>Active</dt>
        <dd>{{ $course->is_active ? 'Yes' : 'No' }}</dd>
    </dl>

    <a href="{{ route('courses.edit', $course) }}">Edit Course</a>
    <a href="{{ route('courses.index') }}">Back to Courses</a>
</x-layouts.app>