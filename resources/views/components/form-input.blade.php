@props(['name', 'label', 'value' => null, 'type' => 'text'])

<div class="form-group">
    <label for="{{ $name }}">{{ $label }}</label>
    <input id="{{ $name }}" name="{{ $name }}" type="{{ $type }}"
        @if ($type !== 'password') value="{{ old($name, $value) }}" @endif {{ $attributes }}>

    @error($name)
        <p class="error" role="alert">{{ $message }}</p>
    @enderror
</div>
