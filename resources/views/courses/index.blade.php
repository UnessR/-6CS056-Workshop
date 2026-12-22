<x-layouts.app title="Courses">
    <div class="mb-5 flex flex-col gap-4 sm:flex-row sm:items-end sm:justify-between">
        <div><p class="text-xs font-semibold uppercase tracking-wider text-blue-700">CATALOG</p><h1 class="mt-1 text-3xl font-bold tracking-tight text-gray-900">Courses</h1><p class="mt-1 text-sm text-gray-600">Browse available courses.</p></div>
        @if (auth()->user()->is_admin)<a class="inline-flex min-h-10 items-center justify-center rounded-md bg-blue-600 px-4 py-2 text-sm font-semibold text-white hover:bg-blue-700" href="{{ route('courses.create') }}">Add course <span aria-hidden="true">＋</span></a>@endif
    </div>

    <form class="mb-4 flex flex-col gap-2 sm:flex-row" method="GET" action="{{ route('courses.index') }}" role="search">
        <label class="sr-only" for="course-search">Search courses</label>
        <input class="min-h-10 w-full rounded-md border border-gray-300 bg-white px-3 py-2 text-sm shadow-sm outline-none placeholder:text-gray-400 focus:border-blue-500 focus:ring-2 focus:ring-blue-200 sm:max-w-md" id="course-search" name="q" type="search" value="{{ $search }}" placeholder="Search course names">
        <button class="inline-flex min-h-10 cursor-pointer items-center justify-center rounded-md border border-gray-300 bg-white px-4 py-2 text-sm font-semibold text-gray-700 hover:bg-gray-100" type="submit">Search</button>
        @if ($search !== '')<a class="inline-flex min-h-10 items-center justify-center rounded-md px-3 text-sm font-semibold text-blue-700 hover:bg-blue-50" href="{{ route('courses.index') }}">Clear</a>@endif
    </form>
    <p id="course-search-error" class="mb-3 rounded-md border border-red-200 bg-red-50 px-3 py-2 text-sm text-red-700" role="alert" hidden></p>

    <section class="overflow-hidden rounded-xl border border-gray-200 bg-white shadow-sm" aria-label="Course list">
        <div class="overflow-x-auto"><table class="w-full min-w-[680px] border-collapse text-left text-sm">
            <thead class="bg-gray-100 text-xs uppercase tracking-wide text-gray-600"><tr><th class="border-b border-gray-200 px-4 py-3 font-semibold">Course</th><th class="border-b border-gray-200 px-4 py-3 font-semibold">Duration</th><th class="border-b border-gray-200 px-4 py-3 font-semibold">Difficulty</th><th class="border-b border-gray-200 px-4 py-3 font-semibold">Fee</th><th class="border-b border-gray-200 px-4 py-3 font-semibold">Status</th><th class="border-b border-gray-200 px-4 py-3 font-semibold">Actions</th></tr></thead>
            <tbody id="course-results" class="divide-y divide-gray-100 text-gray-700">
                @forelse ($courses as $course)
                    <tr class="hover:bg-gray-50"><td class="whitespace-nowrap px-4 py-3"><a class="font-semibold text-gray-900 hover:text-blue-700" href="{{ route('courses.show', $course) }}">{{ $course->name }}</a><span class="mt-1 block max-w-sm truncate text-xs text-gray-500">{{ \Illuminate\Support\Str::limit($course->description, 80) }}</span></td><td class="whitespace-nowrap px-4 py-3">{{ $course->duration }} {{ $course->duration === 1 ? 'week' : 'weeks' }}</td><td class="whitespace-nowrap px-4 py-3">{{ $course->difficulty }}</td><td class="whitespace-nowrap px-4 py-3">{{ number_format((float) $course->fee, 2) }}</td><td class="whitespace-nowrap px-4 py-3">{{ $course->is_active ? 'Active' : 'Inactive' }}</td><td class="whitespace-nowrap px-4 py-3"><div class="flex items-center gap-3"><a class="font-medium text-blue-700 hover:underline" href="{{ route('courses.show', $course) }}">View</a>@if (auth()->user()->is_admin)<a class="font-medium text-blue-700 hover:underline" href="{{ route('courses.edit', $course) }}">Edit</a><x-delete-form :action="route('courses.destroy', $course)" />@endif</div></td></tr>
                @empty
                    <tr><td colspan="6" class="px-4 py-12 text-center text-sm text-gray-500"><strong class="block font-semibold text-gray-900">No courses found.</strong><span class="mt-1 block">Try another search.</span></td></tr>
                @endforelse
            </tbody>
        </table></div>
        <div class="border-t border-gray-200 px-4 py-3" id="course-pagination">{{ $courses->links() }}</div>
    </section>
    <p class="mt-3 text-xs text-gray-500" id="course-count">{{ $courses->total() }} {{ $courses->total() === 1 ? 'course' : 'courses' }}</p>

    <script>
    (() => {
        const input = document.getElementById('course-search');
        const body = document.getElementById('course-results');
        const error = document.getElementById('course-search-error');
        const count = document.getElementById('course-count');
        const pagination = document.getElementById('course-pagination');
        const isAdmin = @json(auth()->user()->is_admin);
        const showUrlTemplate = @json(route('courses.show', ['course' => '__COURSE_ID__']));
        const editUrlTemplate = @json(route('courses.edit', ['course' => '__COURSE_ID__']));
        const deleteUrlTemplate = @json(route('courses.destroy', ['course' => '__COURSE_ID__']));
        let timer;
        let controller;
        const escapeHtml = value => String(value ?? '').replace(/[&<>"']/g, char => ({'&':'&amp;','<':'&lt;','>':'&gt;','"':'&quot;',"'":'&#039;'}[char]));
        const courseUrl = id => showUrlTemplate.replace('__COURSE_ID__', encodeURIComponent(id));
        const courseActionUrl = (template, id) => template.replace('__COURSE_ID__', encodeURIComponent(id));
        const row = course => {
            const url = courseUrl(course.id);
            const actions = isAdmin
                ? `<div class="flex items-center gap-3"><a class="font-medium text-blue-700 hover:underline" href="${url}">View</a><a class="font-medium text-blue-700 hover:underline" href="${courseActionUrl(editUrlTemplate, course.id)}">Edit</a><form method="POST" action="${courseActionUrl(deleteUrlTemplate, course.id)}" class="inline" onsubmit="return confirm('Delete this record?')"><input type="hidden" name="_token" value="${escapeHtml(document.querySelector('meta[name=csrf-token]').content)}"><input type="hidden" name="_method" value="DELETE"><button class="cursor-pointer text-sm font-semibold text-red-600 hover:text-red-800 hover:underline" type="submit">Delete</button></form></div>`
                : `<a class="font-medium text-blue-700 hover:underline" href="${url}">View</a>`;
            return `<tr class="hover:bg-gray-50"><td class="whitespace-nowrap px-4 py-3"><a class="font-semibold text-gray-900 hover:text-blue-700" href="${url}">${escapeHtml(course.name)}</a><span class="mt-1 block max-w-sm truncate text-xs text-gray-500">${escapeHtml(course.description || '')}</span></td><td class="whitespace-nowrap px-4 py-3">${escapeHtml(course.duration)} ${Number(course.duration) === 1 ? 'week' : 'weeks'}</td><td class="whitespace-nowrap px-4 py-3">${escapeHtml(course.difficulty)}</td><td class="whitespace-nowrap px-4 py-3">${Number(course.fee || 0).toFixed(2)}</td><td class="whitespace-nowrap px-4 py-3">${course.is_active ? 'Active' : 'Inactive'}</td><td class="whitespace-nowrap px-4 py-3">${actions}</td></tr>`;
        };
        input.addEventListener('input', () => {
            clearTimeout(timer);
            if (controller) controller.abort();
            timer = setTimeout(async () => {
                controller = new AbortController();
                error.hidden = true;
                try {
                    const url = new URL(@json(route('courses.search')), window.location.origin);
                    url.searchParams.set('search', input.value);
                    const response = await fetch(url, {headers: {'Accept': 'application/json'}, signal: controller.signal});
                    if (!response.ok) throw new Error(`Request failed (${response.status})`);
                    const courses = await response.json();
                    body.innerHTML = courses.length ? courses.map(row).join('') : '<tr><td colspan="6" class="px-4 py-12 text-center text-sm text-gray-500"><strong class="block font-semibold text-gray-900">No courses found.</strong><span class="mt-1 block">Try another search.</span></td></tr>';
                    count.textContent = `${courses.length} ${courses.length === 1 ? 'course' : 'courses'}`;
                    pagination.hidden = true;
                } catch (exception) {
                    if (exception.name === 'AbortError') return;
                    error.textContent = 'Could not search courses. Please try again.';
                    error.hidden = false;
                }
            }, 300);
        });
    })();
    </script>
</x-layouts.app>
