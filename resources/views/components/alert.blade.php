@props(['message' => null])

@if ($message)
    <p class="alert-success" role="status">{{ $message }}</p>
@endif