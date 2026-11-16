<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Edit Course</title>
</head>
<body>
    <h1>Edit Course</h1>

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

    <form action="{{ route('courses.update', $course->id) }}"
          method="POST">
        @csrf
        @method('PUT')

        <p>
            <label for="name">Course name *</label><br>
            <input id="name" name="name" type="text"
                   value="{{ old('name', $course->name) }}"
                   maxlength="255" required>
        </p>

        <p>
            <label for="description">Description *</label><br>
            <textarea id="description" name="description"
                      rows="5" maxlength="5000"
                      required>{{ old('description', $course->description) }}</textarea>
        </p>

        <p>
            <label for="duration">Duration in weeks *</label><br>
            <input id="duration" name="duration" type="number"
                   value="{{ old('duration', $course->duration) }}"
                   min="1" max="4294967295" step="1" required>
        </p>

        <p>
            <label for="fee">Fee *</label><br>
            <input id="fee" name="fee" type="number"
                   value="{{ old('fee', $course->fee) }}"
                   min="0" max="99999999.99" step="0.01" required>
        </p>

        <p>
            <label for="difficulty">Difficulty *</label><br>
            <select id="difficulty" name="difficulty" required>
                @foreach(['Easy', 'Medium', 'Hard'] as $level)
                    <option value="{{ $level }}"
                        @selected(old('difficulty', $course->difficulty) === $level)>
                        {{ $level }}
                    </option>
                @endforeach
            </select>
        </p>

        <p>
            <label for="is_active">Status *</label><br>
            <select id="is_active" name="is_active" required>
                <option value="1"
                    @selected((string) old('is_active', (int) $course->is_active) === '1')>
                    Active
                </option>
                <option value="0"
                    @selected((string) old('is_active', (int) $course->is_active) === '0')>
                    Inactive
                </option>
            </select>
        </p>

        <button type="submit">Save Changes</button>
    </form>

    <p>
        <a href="{{ route('courses.show', $course->id) }}">Cancel</a>
    </p>
</body>
</html>