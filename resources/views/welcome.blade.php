<x-layouts.app title="Home">
    <h1>Training Institute</h1>
    @auth
        <p>Manage your <a href="{{ route('courses.index') }}">courses</a> and the institute’s <a href="{{ route('students.index') }}">students</a>.</p>
    @else
        <p><a href="{{ route('login') }}">Log in</a> or <a href="{{ route('register') }}">register</a> to manage courses and students.</p>
    @endauth
</x-layouts.app>
