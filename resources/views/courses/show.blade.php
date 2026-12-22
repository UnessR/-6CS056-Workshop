<x-layouts.app title="{{ $course->name }}">
    <a class="mb-5 inline-flex items-center text-sm font-medium text-blue-700 hover:text-blue-900 hover:underline" href="{{ route('courses.index') }}">← All courses</a>
    <div class="mb-5 flex flex-col gap-4 sm:flex-row sm:items-end sm:justify-between"><div><p class="text-xs font-semibold uppercase tracking-wider text-blue-700">COURSE #{{ $course->id }}</p><h1 class="mt-1 text-3xl font-bold tracking-tight text-gray-900">{{ $course->name }}</h1><p class="mt-1 text-sm text-gray-600">Course catalog details and availability.</p></div>@if (auth()->user()->is_admin)<a class="inline-flex min-h-10 items-center justify-center rounded-md bg-blue-600 px-4 py-2 text-sm font-semibold text-white hover:bg-blue-700" href="{{ route('courses.edit', $course) }}">Edit course</a>@endif</div>
    <section class="rounded-xl border border-gray-200 bg-white p-5 shadow-sm sm:p-7"><h2 class="text-lg font-semibold text-gray-900">Course details</h2><dl class="mt-5 grid grid-cols-1 gap-5 sm:grid-cols-2">
        <div><dt class="text-sm text-gray-500">Duration</dt><dd class="mt-1 font-semibold text-gray-900">{{ $course->duration }} {{ $course->duration === 1 ? 'week' : 'weeks' }}</dd></div>
        <div><dt class="text-sm text-gray-500">Fee</dt><dd class="mt-1 font-semibold text-gray-900">{{ number_format((float) $course->fee, 2) }}</dd></div>
        <div><dt class="text-sm text-gray-500">Difficulty</dt><dd class="mt-1 font-semibold text-gray-900">{{ $course->difficulty }}</dd></div>
        <div><dt class="text-sm text-gray-500">Status</dt><dd class="mt-1 font-semibold text-gray-900">{{ $course->is_active ? 'Active' : 'Inactive' }}</dd></div>
        <div class="sm:col-span-2"><dt class="text-sm text-gray-500">Description</dt><dd class="mt-1 whitespace-pre-line text-gray-900">{{ $course->description ?: 'No description provided.' }}</dd></div>
        <div><dt class="text-sm text-gray-500">Created</dt><dd class="mt-1 text-gray-900">{{ $course->created_at?->format('M j, Y') }}</dd></div>
        <div><dt class="text-sm text-gray-500">Last updated</dt><dd class="mt-1 text-gray-900">{{ $course->updated_at?->format('M j, Y') }}</dd></div>
    </dl></section>
</x-layouts.app>
