<?php

namespace App\Providers;

use App\Models\Category;
use App\Services\Cache\TagCache;
use App\Services\CartService;
use Illuminate\Support\Facades\URL;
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
        if ($this->app->environment('production')) {
            URL::forceScheme('https');
            $this->forceCanonicalHost();
        }

        View::composer('components.storefront-layout', function ($view) {
            $view->with('cartItemCount', app(CartService::class)->itemCount());

            // Sitewide links to the top-level categories (footer): every page
            // passes link equity to the category hubs, and crawlers reach them
            // in one hop from anywhere.
            $view->with('footerCategories', TagCache::remember(
                ['categories'],
                'layout.footer-categories',
                3600,
                fn () => Category::query()
                    ->whereNull('parent_id')
                    ->where('is_active', true)
                    ->orderBy('sort_order')
                    ->orderBy('name')
                    ->limit(8)
                    ->get(['id', 'name', 'slug'])
            ));
        });
    }

    /**
     * Generate every absolute URL from APP_URL's host, not the request's.
     *
     * Without this, a visit to www.mtradeco.com builds www URLs, and cached
     * output (sitemaps, llms.txt) keeps whichever host the first visitor
     * used. Skipped when APP_URL still points at a local host, so a
     * misconfigured .env can't send every link to localhost.
     */
    private function forceCanonicalHost(): void
    {
        $host = parse_url((string) config('app.url'), PHP_URL_HOST);

        if (! $host || $host === 'localhost' || str_ends_with($host, '.test') || filter_var($host, FILTER_VALIDATE_IP)) {
            return;
        }

        URL::forceRootUrl('https://'.$host);
    }
}
