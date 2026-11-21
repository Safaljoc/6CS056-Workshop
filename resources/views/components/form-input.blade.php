@props(['name', 'label', 'value' => null, 'type' => 'text'])

<div class="form-group">
    <label for="{{ $name }}">{{ $label }}</label>
    <input id="{{ $name }}" name="{{ $name }}" type="{{ $type }}"
        value="{{ old($name, $value) }}" {{ $attributes }}>

    @error($name)
        <p class="error" role="alert">{{ $message }}</p>
    @enderror
</div>