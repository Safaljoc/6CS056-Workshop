<x-layouts.app title="Register">
    <h1>Register</h1>
    <form method="POST" action="{{ route('register.submit') }}">
        @csrf
        <x-form-input name="name" label="Name" autocomplete="name" required />
        <x-form-input name="email" label="Email" type="email" autocomplete="email" required />
        <x-form-input name="password" label="Password" type="password" autocomplete="new-password" required />
        <x-form-input name="password_confirmation" label="Confirm password" type="password" autocomplete="new-password" required />
        <button type="submit">Register</button>
    </form>
</x-layouts.app>
