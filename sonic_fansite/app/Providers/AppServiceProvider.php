<?php

namespace App\Providers;

use Illuminate\Support\ServiceProvider;
use App\Models\WikiPage;
use App\Models\NewsItem;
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

            // Retrieve the eight most visited wiki articles.
            $mostVisitedWikiPages = WikiPage::query()
                ->orderByDesc('number_visited')
                ->orderBy('id')
                ->limit(8)
                ->get();

            // Retrieve the eight latest news entries.
            $latestNewsItems = NewsItem::query()
                ->orderByDesc('published_at')
                ->orderByDesc('id')
                ->limit(8)
                ->get();

            $view->with([
                'mostVisitedWikiPages' => $mostVisitedWikiPages,
                'latestNewsItems' => $latestNewsItems,
            ]);
        });
    }
}
