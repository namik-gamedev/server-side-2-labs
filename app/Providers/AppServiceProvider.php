<?php

namespace App\Providers;

use App\Models\Article;
use App\Models\User;
use App\Observers\ArticleObserver;
use Illuminate\Auth\Access\Response;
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
        Article::observe(ArticleObserver::class);

        Gate::before(static fn (User $user): ?bool => $user->isModerator() ? true : null);
        Gate::define('moderate-comments', static fn (User $user): Response => Response::deny('Модерация доступна модератору.'));
    }
}
