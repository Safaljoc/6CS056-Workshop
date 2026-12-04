<x-layouts.app title="Log in">
    <h1>Log in</h1>
    <form method="POST" action="{{ route('login.submit') }}">
        @csrf
        <x-form-input name="email" label="Email" type="email" autocomplete="email" required />
        <x-form-input name="password" label="Password" type="password" autocomplete="current-password" required />
        <button type="submit">Log in</button>
    </form>
</x-layouts.app>
