<x-layouts.app title="Students">
    <div class="page-heading">
        <div><p class="eyebrow">RECORDS</p><h1>Students</h1><p class="muted">Student contact and profile information.</p></div>
        @if (auth()->user()->is_admin)<a class="button button-primary" href="{{ route('students.create') }}">Add student <span aria-hidden="true">＋</span></a>@endif
    </div>
    <div class="toolbar" role="search">
        <label class="sr-only" for="student-search">Search students</label>
        <input id="student-search" type="search" placeholder="Search name, email or phone" autocomplete="off">
    </div>
    <p id="student-data-error" class="form-error" role="alert" hidden></p>
    <section class="card table-card" aria-label="Student list">
        <div class="table-scroll"><table>
            <thead><tr><th scope="col">Student</th><th scope="col">Email</th><th scope="col">Phone</th><th scope="col">Actions</th></tr></thead>
            <tbody id="student-table-body"><tr><td colspan="4">Loading students…</td></tr></tbody>
        </table></div>
        <div class="pagination-wrap" aria-label="Student pages">
            <button class="button button-secondary" id="student-previous" type="button" disabled>Previous</button>
            <span id="student-page-label" aria-live="polite">Page 1 of 1</span>
            <button class="button button-secondary" id="student-next" type="button" disabled>Next</button>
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
                body.innerHTML = '<tr><td colspan="4" class="empty-state"><strong>No students found</strong><span>Try another search.</span></td></tr>';
                return;
            }
            body.innerHTML = students.map(student => {
                const showUrl = studentUrl(showUrlTemplate, student.id);
                const actions = isAdmin
                    ? `<div class="row-actions"><a href="${showUrl}">View</a><a href="${studentUrl(editUrlTemplate, student.id)}">Edit</a><form method="POST" action="${studentUrl(deleteUrlTemplate, student.id)}" onsubmit="return confirm('Delete this student?')"><input type="hidden" name="_token" value="${escapeHtml(document.querySelector('meta[name=csrf-token]').content)}"><input type="hidden" name="_method" value="DELETE"><button type="submit">Delete</button></form></div>`
                    : `<a href="${showUrl}">View</a>`;
                return `<tr><td><a class="person-link" href="${showUrl}">${escapeHtml(student.name)}</a><span class="cell-subtext">Student #${escapeHtml(student.id)}</span></td><td>${escapeHtml(student.email)}</td><td>${escapeHtml(student.phone)}</td><td>${actions}</td></tr>`;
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
                body.innerHTML = '<tr><td colspan="4">Student data is unavailable.</td></tr>';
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
