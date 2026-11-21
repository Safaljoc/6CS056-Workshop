<x-form-input name="name" label="Name" :value="$course->name" />

<x-form-textarea name="description" label="Description" rows="4"
    :value="$course->description" />

<x-form-input name="duration" label="Duration (weeks)" type="number" min="1" step="1"
    :value="$course->duration" />

<x-form-input name="fee" label="Fee" type="number" min="0" step="0.01"
    :value="$course->fee" />

<div class="form-group">
    <label for="difficulty">Difficulty</label>
    <select id="difficulty" name="difficulty">
        <option value="">Select difficulty</option>
        @foreach (['Easy', 'Medium', 'Hard'] as $level)
            <option value="{{ $level }}" @selected(old('difficulty', $course->difficulty) === $level)>
                {{ $level }}
            </option>
        @endforeach
    </select>

    @error('difficulty')
        <p class="error" role="alert">{{ $message }}</p>
    @enderror
</div>

<div class="form-group">
    <input type="hidden" name="is_active" value="0">
    <input id="is_active" name="is_active" type="checkbox" value="1"
        @checked(old('is_active', $course->is_active))>
    <label for="is_active">Active</label>

    @error('is_active')
        <p class="error" role="alert">{{ $message }}</p>
    @enderror
</div>