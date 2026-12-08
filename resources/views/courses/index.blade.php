<x-layouts.app title="Courses">
    <div class="page-heading">
        <div><p class="eyebrow">CATALOG</p><h1>Courses</h1><p class="muted">Browse available courses.</p></div>
        @if (auth()->user()->is_admin)<a class="button button-primary" href="{{ route('courses.create') }}">Add course <span aria-hidden="true">＋</span></a>@endif
    </div>

    <form class="toolbar" method="GET" action="{{ route('courses.index') }}" role="search">
        <label class="sr-only" for="course-search">Search courses</label>
        <input id="course-search" name="q" type="search" value="{{ $search }}" placeholder="Search course names">
        <button class="button button-secondary" type="submit">Search</button>
        @if ($search !== '')<a class="clear-link" href="{{ route('courses.index') }}">Clear</a>@endif
    </form>
    <p id="course-search-error" class="form-error" role="alert" hidden></p>

    <section class="card table-card" aria-label="Course list">
        <div class="table-scroll"><table>
            <thead><tr><th scope="col">Course</th><th scope="col">Duration</th><th scope="col">Difficulty</th><th scope="col">Fee</th><th scope="col">Status</th><th scope="col">Actions</th></tr></thead>
            <tbody id="course-results">
                @forelse ($courses as $course)
                    <tr><td><a class="person-link" href="{{ route('courses.show', $course) }}">{{ $course->name }}</a><span class="cell-subtext">{{ \Illuminate\Support\Str::limit($course->description, 80) }}</span></td><td>{{ $course->duration }} {{ $course->duration === 1 ? 'week' : 'weeks' }}</td><td>{{ $course->difficulty }}</td><td>{{ number_format((float) $course->fee, 2) }}</td><td>{{ $course->is_active ? 'Active' : 'Inactive' }}</td><td><div class="row-actions"><a href="{{ route('courses.show', $course) }}">View</a>@if (auth()->user()->is_admin)<a href="{{ route('courses.edit', $course) }}">Edit</a><x-delete-form :action="route('courses.destroy', $course)" />@endif</div></td></tr>
                @empty
                    <tr><td colspan="6" class="empty-state"><strong>No courses found</strong><span>Try another search.</span></td></tr>
                @endforelse
            </tbody>
        </table></div>
        <div class="pagination-wrap" id="course-pagination">{{ $courses->links() }}</div>
    </section>
    <p class="list-count" id="course-count">{{ $courses->total() }} {{ $courses->total() === 1 ? 'course' : 'courses' }}</p>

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
                ? `<div class="row-actions"><a href="${url}">View</a><a href="${courseActionUrl(editUrlTemplate, course.id)}">Edit</a><form method="POST" action="${courseActionUrl(deleteUrlTemplate, course.id)}" class="inline-form" onsubmit="return confirm('Delete this record?')"><input type="hidden" name="_token" value="${escapeHtml(document.querySelector('meta[name=csrf-token]').content)}"><input type="hidden" name="_method" value="DELETE"><button class="text-button text-danger" type="submit">Delete</button></form></div>`
                : `<a href="${url}">View</a>`;
            return `<tr><td><a class="person-link" href="${url}">${escapeHtml(course.name)}</a><span class="cell-subtext">${escapeHtml(course.description || '')}</span></td><td>${escapeHtml(course.duration)} ${Number(course.duration) === 1 ? 'week' : 'weeks'}</td><td>${escapeHtml(course.difficulty)}</td><td>${Number(course.fee || 0).toFixed(2)}</td><td>${course.is_active ? 'Active' : 'Inactive'}</td><td>${actions}</td></tr>`;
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
                    body.innerHTML = courses.length ? courses.map(row).join('') : '<tr><td colspan="6" class="empty-state"><strong>No courses found</strong><span>Try another search.</span></td></tr>';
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
