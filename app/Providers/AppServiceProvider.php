<?php

namespace App\Providers;

use App\Models\Course;
use App\Models\User;
use Illuminate\Support\Facades\Gate;
use Illuminate\Support\ServiceProvider;

class AppServiceProvider extends ServiceProvider
{
    public function register(): void
    {
        //
    }

    public function boot(): void
    {
        Gate::define('update-course', function (User $user, Course $course) {
            return $user->id === $course->user_id || $user->role === 'admin';
        });

        Gate::define('delete-course', function (User $user, Course $course) {
            return $user->id === $course->user_id || $user->role === 'admin';
        });
    }
}