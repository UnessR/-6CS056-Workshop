<?php

namespace App\Providers;

use App\Models\Course;
use App\Models\User;
use Illuminate\Support\Facades\Gate;
use Illuminate\Support\ServiceProvider;

class AppServiceProvider extends ServiceProvider
{
    /**
     * Register any application services.
     */
    public function register(): void
    {
        //
    }

    /**
     * Bootstrap any application services.
     */
    public function boot(): void
    {
        Gate::define('view-course', fn (User $user, Course $course): bool => true);

        Gate::define('manage-course', fn (User $user, Course $course): bool => $user->is_admin);
        Gate::define('manage-courses', fn (User $user): bool => $user->is_admin);
        Gate::define('manage-students', fn (User $user): bool => $user->is_admin);
    }
}
