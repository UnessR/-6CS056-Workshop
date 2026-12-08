<x-layouts.app title="Log in">
    <section class="auth-panel">
        <div class="form-heading">
            <p class="eyebrow">WELCOME BACK</p>
            <h1>Log in</h1>
            <p class="muted">Sign in to view your courses and student records.</p>
        </div>
        <form method="POST" action="{{ route('login.store') }}" class="card form-card">
            @csrf
            <div class="form-grid">
                <x-form-input name="email" label="Email" type="email" autocomplete="email" required autofocus />
                <x-form-input name="password" label="Password" type="password" autocomplete="current-password" required />
            </div>
            <div class="form-actions">
                <a class="button button-secondary" href="{{ route('register') }}">Create an account</a>
                <button class="button button-primary" type="submit">Log in</button>
            </div>
        </form>
    </section>
</x-layouts.app>
