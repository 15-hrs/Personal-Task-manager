<?php

namespace App\Providers;

use App\Models\Task;
use Illuminate\Support\Facades\View;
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
        View::composer(['layouts.app', 'partials.task-modal'], function ($view) {
            $user = auth()->user();

            if (! $user) {
                return;
            }

            $view->with([
                'navCounts' => [
                    'open' => Task::ownedBy($user)->open()->count(),
                    'today' => Task::ownedBy($user)->dueToday()->count(),
                ],
                'unreadCount' => $user->notifications()->unread()->count(),
                'sidebarCategories' => $user->categories()->orderBy('name')->get(),
            ]);
        });
    }
}
