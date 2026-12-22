<x-layouts.app title="Students">
    <div class="mb-5 flex flex-col gap-4 sm:flex-row sm:items-end sm:justify-between">
        <div><p class="text-xs font-semibold uppercase tracking-wider text-blue-700">RECORDS</p><h1 class="mt-1 text-3xl font-bold tracking-tight text-gray-900">Students</h1><p class="mt-1 text-sm text-gray-600">Student contact and profile information.</p></div>
        @if (auth()->user()->is_admin)<a class="inline-flex min-h-10 items-center justify-center rounded-md bg-blue-600 px-4 py-2 text-sm font-semibold text-white hover:bg-blue-700" href="{{ route('students.create') }}">Add student <span aria-hidden="true">＋</span></a>@endif
    </div>
    <div class="mb-4" role="search">
        <label class="sr-only" for="student-search">Search students</label>
        <input class="min-h-10 w-full rounded-md border border-gray-300 bg-white px-3 py-2 text-sm shadow-sm outline-none placeholder:text-gray-400 focus:border-blue-500 focus:ring-2 focus:ring-blue-200 sm:max-w-md" id="student-search" type="search" placeholder="Search name, email or phone" autocomplete="off">
    </div>
    <p id="student-data-error" class="mb-3 rounded-md border border-red-200 bg-red-50 px-3 py-2 text-sm text-red-700" role="alert" hidden></p>
    <section class="overflow-hidden rounded-xl border border-gray-200 bg-white shadow-sm" aria-label="Student list">
        <div class="overflow-x-auto"><table class="w-full min-w-[600px] border-collapse text-left text-sm">
            <thead class="bg-gray-100 text-xs uppercase tracking-wide text-gray-600"><tr><th class="border-b border-gray-200 px-4 py-3 font-semibold">Student</th><th class="border-b border-gray-200 px-4 py-3 font-semibold">Email</th><th class="border-b border-gray-200 px-4 py-3 font-semibold">Phone</th><th class="border-b border-gray-200 px-4 py-3 font-semibold">Actions</th></tr></thead>
            <tbody id="student-table-body" class="divide-y divide-gray-100 text-gray-700"><tr><td class="px-4 py-3" colspan="4">Loading students…</td></tr></tbody>
        </table></div>
        <div class="flex flex-wrap items-center justify-between gap-3 border-t border-gray-200 px-4 py-3" aria-label="Student pages">
            <button class="inline-flex min-h-9 cursor-pointer items-center justify-center rounded-md border border-gray-300 bg-white px-3 py-1.5 text-sm font-medium text-gray-700 hover:bg-gray-100 disabled:cursor-not-allowed disabled:opacity-50" id="student-previous" type="button" disabled>Previous</button>
            <span class="text-sm text-gray-600" id="student-page-label" aria-live="polite">Page 1 of 1</span>
            <button class="inline-flex min-h-9 cursor-pointer items-center justify-center rounded-md border border-gray-300 bg-white px-3 py-1.5 text-sm font-medium text-gray-700 hover:bg-gray-100 disabled:cursor-not-allowed disabled:opacity-50" id="student-next" type="button" disabled>Next</button>
        </div>
    </section>
    <script>
    (() => {
        const body = document.getElementById('student-table-body');
        const input = document.getElementById('student-search');
        const error = document.getElementById('student-data-error');
        const previous = document.getElementById('student-previous');
        const next = document.getElementById('student-next');
        const pageLabel = document.getElementById('student-page-label');
        const isAdmin = @json(auth()->user()->is_admin);
        const showUrlTemplate = @json(route('students.show', ['student' => '__STUDENT_ID__']));
        const editUrlTemplate = @json(route('students.edit', ['student' => '__STUDENT_ID__']));
        const deleteUrlTemplate = @json(route('students.destroy', ['student' => '__STUDENT_ID__']));
        let page = 1;
        let lastPage = 1;
        let timer;
        let controller;
        const escapeHtml = value => String(value ?? '').replace(/[&<>"']/g, char => ({'&':'&amp;','<':'&lt;','>':'&gt;','"':'&quot;',"'":'&#039;'}[char]));
        const studentUrl = (template, id) => template.replace('__STUDENT_ID__', encodeURIComponent(id));
        function render(students) {
            if (!students.length) {
                body.innerHTML = '<tr><td colspan="4" class="px-4 py-12 text-center text-sm text-gray-500"><strong class="block font-semibold text-gray-900">No students found.</strong><span class="mt-1 block">Try another search.</span></td></tr>';
                return;
            }
            body.innerHTML = students.map(student => {
                const showUrl = studentUrl(showUrlTemplate, student.id);
                const actions = isAdmin
                    ? `<div class="flex items-center gap-3"><a class="font-medium text-blue-700 hover:underline" href="${showUrl}">View</a><a class="font-medium text-blue-700 hover:underline" href="${studentUrl(editUrlTemplate, student.id)}">Edit</a><form method="POST" action="${studentUrl(deleteUrlTemplate, student.id)}" class="inline" onsubmit="return confirm('Delete this record?')"><input type="hidden" name="_token" value="${escapeHtml(document.querySelector('meta[name=csrf-token]').content)}"><input type="hidden" name="_method" value="DELETE"><button class="cursor-pointer text-sm font-semibold text-red-600 hover:text-red-800 hover:underline" type="submit">Delete</button></form></div>`
                    : `<a class="font-medium text-blue-700 hover:underline" href="${showUrl}">View</a>`;
                return `<tr class="hover:bg-gray-50"><td class="whitespace-nowrap px-4 py-3"><a class="font-semibold text-gray-900 hover:text-blue-700" href="${showUrl}">${escapeHtml(student.name)}</a><span class="mt-1 block text-xs text-gray-500">Student #${escapeHtml(student.id)}</span></td><td class="whitespace-nowrap px-4 py-3">${escapeHtml(student.email)}</td><td class="whitespace-nowrap px-4 py-3">${escapeHtml(student.phone)}</td><td class="whitespace-nowrap px-4 py-3">${actions}</td></tr>`;
            }).join('');
        }
        async function loadStudents() {
            if (controller) controller.abort();
            controller = new AbortController();
            error.hidden = true;
            try {
                const url = new URL(@json(route('students.data')), window.location.origin);
                url.searchParams.set('page', page);
                url.searchParams.set('search', input.value);
                const response = await fetch(url, {headers: {'Accept': 'application/json'}, signal: controller.signal});
                if (!response.ok) throw new Error(`Request failed (${response.status})`);
                const data = await response.json();
                page = data.current_page;
                lastPage = data.last_page;
                render(data.students);
                pageLabel.textContent = `Page ${page} of ${lastPage}`;
                previous.disabled = page <= 1;
                next.disabled = page >= lastPage;
            } catch (exception) {
                if (exception.name === 'AbortError') return;
                error.textContent = 'Could not load students. Please try again.';
                error.hidden = false;
                body.innerHTML = '<tr><td class="px-4 py-3" colspan="4">Student data is unavailable.</td></tr>';
            }
        }
        previous.addEventListener('click', () => { if (page > 1) { page--; loadStudents(); } });
        next.addEventListener('click', () => { if (page < lastPage) { page++; loadStudents(); } });
        input.addEventListener('input', () => {
            clearTimeout(timer);
            if (controller) controller.abort();
            page = 1;
            timer = setTimeout(loadStudents, 300);
        });
        document.addEventListener('DOMContentLoaded', loadStudents);
    })();
    </script>
</x-layouts.app>
