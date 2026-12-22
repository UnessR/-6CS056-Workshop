<header class="bg-gray-900 text-white shadow-sm">
    <div class="mx-auto flex max-w-6xl flex-col gap-3 px-4 py-3 md:flex-row md:items-center md:justify-between md:px-6">
        <a href="{{ route('home') }}" class="flex items-center gap-2.5 text-white hover:opacity-90">
            <span class="flex h-9 w-9 items-center justify-center rounded-md bg-blue-600 text-sm font-bold text-white" aria-hidden="true">TI</span>
            <span class="text-base font-semibold tracking-tight sm:text-lg">
                Training Institute
                <span class="ml-1.5 text-xs font-normal text-gray-400">Workshop 2 · MVC + DRY</span>
            </span>
        </a>

        <nav class="flex flex-wrap items-center gap-2" aria-label="Main navigation">
            @auth
                <a
                    href="{{ route('students.index') }}"
                    @class([
                        'rounded-md px-3 py-2 text-sm font-medium transition-colors',
                        'bg-gray-700 text-white' => request()->routeIs('students.*'),
                        'text-gray-300 hover:bg-gray-800 hover:text-white' => !request()->routeIs('students.*'),
                    ])
                >Students</a>

                <a
                    href="{{ route('courses.index') }}"
                    @class([
                        'rounded-md px-3 py-2 text-sm font-medium transition-colors',
                        'bg-gray-700 text-white' => request()->routeIs('courses.*'),
                        'text-gray-300 hover:bg-gray-800 hover:text-white' => !request()->routeIs('courses.*'),
                    ])
                >Courses</a>

                <span class="px-2 py-1 text-xs text-gray-300 sm:text-sm">
                    {{ auth()->user()->name }}@if (auth()->user()->is_admin) · Admin @endif
                </span>

                <form method="POST" action="{{ route('logout') }}" class="inline">
                    @csrf
                    <button
                        type="submit"
                        class="cursor-pointer rounded-md border border-gray-700 bg-gray-800 px-3 py-2 text-sm font-medium text-gray-200 transition-colors hover:bg-gray-700 hover:text-white"
                    >Log out</button>
                </form>
            @else
                <a
                    href="{{ route('login') }}"
                    @class([
                        'rounded-md px-3 py-2 text-sm font-medium transition-colors',
                        'bg-gray-700 text-white' => request()->routeIs('login'),
                        'text-gray-300 hover:bg-gray-800 hover:text-white' => !request()->routeIs('login'),
                    ])
                >Log in</a>

                <a
                    href="{{ route('register') }}"
                    @class([
                        'rounded-md px-3 py-2 text-sm font-medium transition-colors',
                        'bg-blue-600 text-white hover:bg-blue-500' => request()->routeIs('register'),
                        'text-gray-300 hover:bg-gray-800 hover:text-white' => !request()->routeIs('register'),
                    ])
                >Register</a>
            @endauth
        </nav>
    </div>
</header>