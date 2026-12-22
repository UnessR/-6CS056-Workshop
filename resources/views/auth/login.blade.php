<x-layouts.app title="Log in">
    <section class="mx-auto w-full max-w-md py-4 sm:py-8">
        <div class="mb-5 text-center">
            <p class="text-xs font-semibold uppercase tracking-wider text-blue-700">WELCOME BACK</p>
            <h1 class="mt-1 text-3xl font-bold tracking-tight text-gray-900">Log in</h1>
            <p class="mt-2 text-sm text-gray-600">Sign in to view your courses and student records.</p>
        </div>
        <form method="POST" action="{{ route('login.store') }}" class="rounded-xl border border-gray-200 bg-white p-5 shadow-sm sm:p-7">
            @csrf
            <div class="grid grid-cols-1 gap-4">
                <x-form-input name="email" label="Email" type="email" autocomplete="email" required autofocus />
                <x-form-input name="password" label="Password" type="password" autocomplete="current-password" required />
            </div>
            <div class="mt-6 flex flex-col-reverse gap-3 sm:flex-row sm:justify-between">
                <a class="inline-flex min-h-10 items-center justify-center rounded-md border border-gray-300 bg-white px-4 py-2 text-sm font-semibold text-gray-700 hover:bg-gray-50" href="{{ route('register') }}">Create an account</a>
                <button class="inline-flex min-h-10 cursor-pointer items-center justify-center rounded-md bg-blue-600 px-4 py-2 text-sm font-semibold text-white hover:bg-blue-700" type="submit">Log in</button>
            </div>
        </form>
    </section>
</x-layouts.app>
