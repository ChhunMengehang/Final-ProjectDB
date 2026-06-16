<?php

namespace App\Providers;

use Illuminate\Support\ServiceProvider;
use Illuminate\Support\Facades\View;
use Illuminate\Support\Facades\Auth;
use App\Models\Task;

class AppServiceProvider extends ServiceProvider
{
    public function register(): void
    {
        //
    }

    public function boot(): void
    {
        // This shares the pending task count with all blade views automatically
        View::composer('*', function ($view) {
            if (Auth::check()) {
                $pendingCount = Task::where('user_id', Auth::id())
                                    ->where('status', 'pending')
                                    ->count();
                $view->with('globalPendingTasksCount', $pendingCount);
            } else {
                $view->with('globalPendingTasksCount', 0);
            }
        });
    }
}
