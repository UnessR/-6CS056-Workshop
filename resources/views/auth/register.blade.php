<x-layouts.app title="Register">
    <section class="auth-panel">
        <div class="form-heading">
            <p class="eyebrow">TRAINING INSTITUTE</p>
            <h1>Create an account</h1>
            <p class="muted">New accounts receive the standard user role.</p>
        </div>
        <form method="POST" action="{{ route('register.store') }}" class="card form-card">
            @csrf
            <div class="form-grid">
                <x-form-input name="name" label="Name" autocomplete="name" required autofocus />
                <x-form-input name="email" label="Email" type="email" autocomplete="email" required />
                <x-form-input name="password" label="Password" type="password" autocomplete="new-password" required />
                <x-form-input name="password_confirmation" label="Confirm password" type="password" autocomplete="new-password" required />
            </div>
            <div class="form-actions">
                <a class="button button-secondary" href="{{ route('login') }}">Already registered?</a>
                <button class="button button-primary" type="submit">Register</button>
            </div>
        </form>
    </section>
</x-layouts.app>
