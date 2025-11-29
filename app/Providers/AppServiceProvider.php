<?php

namespace App\Providers;

use Illuminate\Support\ServiceProvider;
use App\Models\Variable;
use Illuminate\Support\Facades\Vite;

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
        view()->composer('*', function ($view)
        {
            $fast = Variable::where('type', 1)->get();
            $links = Variable::where('type', 2)->get();
            $view->with('fast', $fast);
            $view->with('links', $links);
        });
    }
}
