<?php

namespace App\Providers;

use Illuminate\Support\ServiceProvider;
use App\Models\WikiPage;
use Illuminate\Support\Facades\View;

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
        View::composer('partials.side-panels', function ($view) {
            $mostVisitedWikiPages = WikiPage::query()
                ->orderByDesc('number_visited')
                ->orderBy('id')
                ->limit(8)
                ->get();

            $view->with('mostVisitedWikiPages', $mostVisitedWikiPages);
        });
    }
}
