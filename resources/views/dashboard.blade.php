<x-layouts.app title="Home">
    <section class="rounded-xl border border-gray-200 bg-white p-6 shadow-sm sm:p-9">
        <p class="text-xs font-semibold uppercase tracking-wider text-blue-700">WORKSHOP 2 · MVC + DRY</p>
        <h1 class="mt-2 text-3xl font-bold tracking-tight text-gray-900 sm:text-4xl">Training Institute<br><span class="text-blue-700">Management</span></h1>
        <p class="mt-3 max-w-2xl text-gray-600">Sign in to browse the course catalog and student records.</p>
        <div class="mt-5 flex flex-col gap-3 sm:flex-row">
            @auth
                <a class="inline-flex min-h-10 items-center justify-center rounded-md bg-blue-600 px-4 py-2 text-sm font-semibold text-white hover:bg-blue-700" href="{{ route('students.index') }}">Browse students <span aria-hidden="true">→</span></a>
                <a class="inline-flex min-h-10 items-center justify-center rounded-md border border-gray-300 bg-white px-4 py-2 text-sm font-semibold text-gray-700 hover:bg-gray-50" href="{{ route('courses.index') }}">Browse courses</a>
            @else
                <a class="inline-flex min-h-10 items-center justify-center rounded-md bg-blue-600 px-4 py-2 text-sm font-semibold text-white hover:bg-blue-700" href="{{ route('login') }}">Log in</a>
                <a class="inline-flex min-h-10 items-center justify-center rounded-md border border-gray-300 bg-white px-4 py-2 text-sm font-semibold text-gray-700 hover:bg-gray-50" href="{{ route('register') }}">Create an account</a>
            @endauth
        </div>
    </section>
    @auth
    <div class="mt-5 grid grid-cols-1 gap-4 md:grid-cols-2">
        <a class="flex items-start gap-4 rounded-xl border border-gray-200 bg-white p-5 shadow-sm hover:border-blue-300 hover:bg-blue-50/30" href="{{ route('students.index') }}"><span class="flex h-10 w-10 shrink-0 items-center justify-center rounded-lg bg-blue-100 text-sm font-bold text-blue-700" aria-hidden="true">01</span><span><strong class="block text-base text-gray-900">Students</strong><small class="mt-1 block text-sm text-gray-600">Create profiles, update contact details, and view saved records.</small></span></a>
        <a class="flex items-start gap-4 rounded-xl border border-gray-200 bg-white p-5 shadow-sm hover:border-blue-300 hover:bg-blue-50/30" href="{{ route('courses.index') }}"><span class="flex h-10 w-10 shrink-0 items-center justify-center rounded-lg bg-blue-100 text-sm font-bold text-blue-700" aria-hidden="true">02</span><span><strong class="block text-base text-gray-900">Courses</strong><small class="mt-1 block text-sm text-gray-600">Maintain course descriptions, duration, fees, and availability.</small></span></a>
    </div>
    <p class="mt-4 text-sm text-gray-500">Students and courses are independent in this workshop. Course changes are managed by administrators.</p>
    @endauth
</x-layouts.app>
