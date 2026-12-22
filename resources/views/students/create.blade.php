<x-layouts.app title="Add student">
    <a class="mb-5 inline-flex items-center text-sm font-medium text-blue-700 hover:text-blue-900 hover:underline" href="{{ route('students.index') }}">← All students</a>
    <div class="mb-5"><p class="text-xs font-semibold uppercase tracking-wider text-blue-700">NEW RECORD</p><h1 class="mt-1 text-2xl font-bold tracking-tight text-gray-900 sm:text-3xl">Add a student</h1><p class="mt-1 text-sm text-gray-600">Enter the student's details. Required fields are marked.</p></div>
    <form class="w-full max-w-3xl rounded-xl border border-gray-200 bg-white p-5 shadow-sm sm:p-7" method="POST" action="{{ route('students.store') }}">
        @csrf
        <x-students.form :student="$student" />
        <div class="mt-6 flex flex-col-reverse gap-3 sm:flex-row sm:justify-end"><a class="inline-flex min-h-10 items-center justify-center rounded-md border border-gray-300 bg-white px-4 py-2 text-sm font-semibold text-gray-700 hover:bg-gray-50" href="{{ route('students.index') }}">Cancel</a><button class="inline-flex min-h-10 cursor-pointer items-center justify-center rounded-md bg-blue-600 px-4 py-2 text-sm font-semibold text-white hover:bg-blue-700" type="submit">Create student</button></div>
    </form>
</x-layouts.app>
