<header>
    <nav aria-label="Main navigation">
        @auth
            <a href="{{ route('courses.index') }}"
                @if (request()->routeIs('courses.*')) aria-current="page" @endif>
                Courses
            </a>
            <a href="{{ route('students.index') }}"
                @if (request()->routeIs('students.*')) aria-current="page" @endif>
                Students
            </a>
            <span>{{ auth()->user()->name }} · {{ ucfirst(auth()->user()->role) }}</span>
            <form class="logout-form" method="POST" action="{{ route('logout') }}">
                @csrf
                <button type="submit">Log out</button>
            </form>
        @endauth
        @guest
            <a href="{{ route('register') }}" @if (request()->routeIs('register')) aria-current="page" @endif>Register</a>
            <a href="{{ route('login') }}" @if (request()->routeIs('login')) aria-current="page" @endif>Log in</a>
        @endguest
    </nav>
</header>
