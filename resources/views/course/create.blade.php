<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Create Course</title>
</head>
<body>
    <h1>Create Course</h1>

    @if(session('success'))
        <p role="status">{{ session('success') }}</p>
    @endif

    @if($errors->any())
        <div role="alert">
            <p>Please correct these errors:</p>
            <ul>
                @foreach($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <form action="{{ route('courses.store') }}" method="POST">
        @csrf

        <p>
            <label for="name">Course name *</label><br>
            <input id="name" name="name" type="text"
                   value="{{ old('name') }}"
                   maxlength="255" required>
        </p>

        <p>
            <label for="description">Description *</label><br>
            <textarea id="description" name="description"
                      rows="5" maxlength="5000"
                      required>{{ old('description') }}</textarea>
        </p>

        <p>
            <label for="duration">Duration in weeks *</label><br>
            <input id="duration" name="duration" type="number"
                   value="{{ old('duration') }}"
                   min="1" max="4294967295" step="1" required>
        </p>

        <p>
            <label for="fee">Fee *</label><br>
            <input id="fee" name="fee" type="number"
                   value="{{ old('fee') }}"
                   min="0" max="99999999.99" step="0.01" required>
        </p>

        <p>
            <label for="difficulty">Difficulty *</label><br>
            <select id="difficulty" name="difficulty" required>
                <option value="">Choose difficulty</option>
                @foreach(['Easy', 'Medium', 'Hard'] as $level)
                    <option value="{{ $level }}"
                            @selected(old('difficulty') === $level)>
                        {{ $level }}
                    </option>
                @endforeach
            </select>
        </p>

        <p>
            <label for="is_active">Status *</label><br>
            <select id="is_active" name="is_active" required>
                <option value="1"
                        @selected((string) old('is_active', '1') === '1')>
                    Active
                </option>
                <option value="0"
                        @selected((string) old('is_active', '1') === '0')>
                    Inactive
                </option>
            </select>
        </p>

        <button type="submit">Create Course</button>
    </form>
    <p>
    <a href="{{ route('courses.index') }}">Back to Courses</a>
</p>
    <p>
        <a href="{{ route('students.index') }}">Students</a>
    </p>
</body>
</html>