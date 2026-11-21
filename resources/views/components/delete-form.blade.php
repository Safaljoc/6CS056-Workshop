@props(['action'])

<form action="{{ $action }}" method="POST" class="delete-form"
    onsubmit="return confirm('Delete this record?');">
    @csrf
    @method('DELETE')
    <button type="submit" class="danger">Delete</button>
</form>