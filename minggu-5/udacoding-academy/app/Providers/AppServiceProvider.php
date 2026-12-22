<?php

namespace App\Providers;

use App\Models\Article;
use App\Models\Course;
use App\Models\User;
use App\Policies\ArticlePolicy;
use App\Policies\CoursePolicy;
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
        // Daftarkan Policy untuk Course dan Article
        Gate::policy(Course::class, CoursePolicy::class);
        Gate::policy(Article::class, ArticlePolicy::class);

        // Gate sederhana untuk cek hak akses di Blade (@can) dan Controller
        Gate::define('access-admin', fn (User $user): bool => $user->isAdmin());
        Gate::define('access-mentor', fn (User $user): bool => $user->isMentor() || $user->isAdmin());
        Gate::define('enroll-course', fn (User $user): bool => $user->isPeserta());
    }
}
