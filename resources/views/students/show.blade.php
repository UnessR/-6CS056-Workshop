<x-layouts.app title="{{ $student->name }}">
    <a class="mb-5 inline-flex items-center text-sm font-medium text-blue-700 hover:text-blue-900 hover:underline" href="{{ route('students.index') }}">← All students</a>
    <div class="mb-5 flex flex-col gap-4 sm:flex-row sm:items-end sm:justify-between"><div><p class="text-xs font-semibold uppercase tracking-wider text-blue-700">STUDENT #{{ $student->id }}</p><h1 class="mt-1 text-3xl font-bold tracking-tight text-gray-900">{{ $student->name }}</h1><p class="mt-1 text-sm text-gray-600">Student profile and contact information.</p></div>@if (auth()->user()->is_admin)<a class="inline-flex min-h-10 items-center justify-center rounded-md bg-blue-600 px-4 py-2 text-sm font-semibold text-white hover:bg-blue-700" href="{{ route('students.edit', $student) }}">Edit student</a>@endif</div>
    <section class="rounded-xl border border-gray-200 bg-white p-5 shadow-sm sm:p-7"><h2 class="text-lg font-semibold text-gray-900">Profile</h2><dl class="mt-5 grid grid-cols-1 gap-5 sm:grid-cols-2">
        <div><dt class="text-sm text-gray-500">Email</dt><dd class="mt-1 break-all font-semibold text-gray-900"><a class="hover:text-blue-700 hover:underline" href="mailto:{{ $student->email }}">{{ $student->email }}</a></dd></div>
        <div><dt class="text-sm text-gray-500">Phone</dt><dd class="mt-1 font-semibold text-gray-900"><a class="hover:text-blue-700 hover:underline" href="tel:{{ $student->phone }}">{{ $student->phone }}</a></dd></div>
        <div><dt class="text-sm text-gray-500">Date of birth</dt><dd class="mt-1 font-semibold text-gray-900">{{ $student->date_of_birth?->format('F j, Y') ?? 'Not provided' }}</dd></div>
        <div><dt class="text-sm text-gray-500">Age</dt><dd class="mt-1 font-semibold text-gray-900">{{ $student->age ?? 'Not available' }}</dd></div>
        <div class="sm:col-span-2"><dt class="text-sm text-gray-500">Address</dt><dd class="mt-1 whitespace-pre-line text-gray-900">{{ $student->address ?: 'Not provided' }}</dd></div>
        <div><dt class="text-sm text-gray-500">Created</dt><dd class="mt-1 text-gray-900">{{ $student->created_at?->format('M j, Y') }}</dd></div>
        <div><dt class="text-sm text-gray-500">Last updated</dt><dd class="mt-1 text-gray-900">{{ $student->updated_at?->format('M j, Y') }}</dd></div>
    </dl></section>
</x-layouts.app>
