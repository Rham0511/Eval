<?php

namespace App\Providers;

use Illuminate\Support\ServiceProvider;
use Illuminate\Support\Facades\View;
use App\Models\User;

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
        // Share pending employee count with master layout for sidebar badge
        View::composer('layouts.master', function ($view) {
            try {
                $pending = User::where('role', 'employee')->where('approved', false)->count();
            } catch (\Throwable $e) {
                $pending = 0;
            }
            $view->with('pendingEmployees', $pending);
        });
    }
}
