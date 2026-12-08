<x-layouts.app title="Home">
    <section class="welcome-panel">
        <p class="eyebrow">WORKSHOP 2 · MVC + DRY</p>
        <h1>Training Institute<br><span>Management</span></h1>
        <p class="welcome-copy">Sign in to browse the course catalog and student records.</p>
        <div class="welcome-actions">
            @auth
                <a class="button button-primary" href="{{ route('students.index') }}">Browse students <span aria-hidden="true">→</span></a>
                <a class="button button-secondary" href="{{ route('courses.index') }}">Browse courses</a>
            @else
                <a class="button button-primary" href="{{ route('login') }}">Log in</a>
                <a class="button button-secondary" href="{{ route('register') }}">Create an account</a>
            @endauth
        </div>
    </section>
    @auth
    <div class="dashboard-grid">
        <a class="dashboard-card" href="{{ route('students.index') }}"><span class="dashboard-icon" aria-hidden="true">01</span><span><strong>Students</strong><small>Create profiles, update contact details, and view saved records.</small></span><span class="card-arrow" aria-hidden="true">↗</span></a>
        <a class="dashboard-card" href="{{ route('courses.index') }}"><span class="dashboard-icon" aria-hidden="true">02</span><span><strong>Courses</strong><small>Maintain course descriptions, duration, fees, and availability.</small></span><span class="card-arrow" aria-hidden="true">↗</span></a>
    </div>
    <p class="dashboard-note">Students and courses are independent in this workshop. Courses are listed only for their owner, with administrators able to access every course.</p>
    @endauth
</x-layouts.app>
