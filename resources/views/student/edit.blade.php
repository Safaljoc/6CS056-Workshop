<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Edit Student</title>
</head>
<body>
    <h1>Edit Student</h1>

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

    <form action="{{ route('students.update', $student->id) }}"
          method="POST">
        @csrf
        @method('PUT')

        <p>
            <label for="name">Name *</label><br>
            <input id="name" name="name" type="text"
                   value="{{ old('name', $student->name) }}"
                   maxlength="255" required>
        </p>

        <p>
            <label for="email">Email *</label><br>
            <input id="email" name="email" type="email"
                   value="{{ old('email', $student->email) }}"
                   maxlength="255" required>
        </p>

        <p>
            <label for="phone">Phone *</label><br>
            <input id="phone" name="phone" type="tel"
                   value="{{ old('phone', $student->phone) }}"
                   maxlength="20" required>
        </p>

        <p>
            <label for="address">Address</label><br>
            <textarea id="address" name="address"
                      maxlength="500">{{ old('address', $student->address) }}</textarea>
        </p>

        <p>
            <label for="date_of_birth">Date of birth</label><br>
            <input id="date_of_birth" name="date_of_birth" type="date"
                   value="{{ old('date_of_birth', $student->date_of_birth) }}">
        </p>

        <button type="submit">Save Changes</button>
    </form>

    <p>
        <a href="{{ route('students.show', $student->id) }}">Cancel</a>
    </p>
</body>
</html>