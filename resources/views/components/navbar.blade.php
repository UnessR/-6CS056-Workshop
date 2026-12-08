<header class="site-header">
    <a class="brand" href="{{ route('home') }}">
        <span class="brand-mark" aria-hidden="true">TI</span>
        <span>Training Institute<span class="brand-caption">Workshop 2 · MVC + DRY</span></span>
    </a>
    <nav class="main-nav" aria-label="Main navigation">
        @auth
            <a href="{{ route('students.index') }}" @class(['active' => request()->routeIs('students.*')])>Students</a>
            <a href="{{ route('courses.index') }}" @class(['active' => request()->routeIs('courses.*')])>Courses</a>
            <span class="nav-user">{{ auth()->user()->name }}@if (auth()->user()->is_admin) · Admin @endif</span>
            <form method="POST" action="{{ route('logout') }}" class="nav-logout">
                @csrf
                <button class="button button-secondary" type="submit">Log out</button>
            </form>
        @else
            <a href="{{ route('login') }}" @class(['active' => request()->routeIs('login')])>Log in</a>
            <a href="{{ route('register') }}" @class(['active' => request()->routeIs('register')])>Register</a>
        @endauth
    </nav>
</header>
