<?php

namespace App\Http\Controllers;

use App\Models\Category;
use App\Models\Product;
use App\Support\PolicyPages;
use Illuminate\Contracts\Support\Responsable;
use Illuminate\Support\Facades\Cache;
use Spatie\Sitemap\Sitemap;
use Spatie\Sitemap\SitemapIndex;
use Spatie\Sitemap\Tags\Sitemap as SitemapTag;
use Spatie\Sitemap\Tags\Url;

class SitemapController extends Controller
{
    private const CACHE_TTL_SECONDS = 3600;

    public function index(): Responsable
    {
        return Cache::remember('sitemap.index', self::CACHE_TTL_SECONDS, function () {
            return SitemapIndex::create()
                ->add(SitemapTag::create(route('sitemap.products')))
                ->add(SitemapTag::create(route('sitemap.categories')))
                ->add(SitemapTag::create(route('sitemap.pages')));
        });
    }

    public function products(): Responsable
    {
        return Cache::remember('sitemap.products', self::CACHE_TTL_SECONDS, function () {
            $sitemap = Sitemap::create();

            Product::query()
                ->active()
                ->orderBy('id')
                ->chunk(200, function ($products) use ($sitemap) {
                    foreach ($products as $product) {
                        $sitemap->add(
                            Url::create(route('product.show', $product))
                                ->setLastModificationDate($product->updated_at)
                                ->setChangeFrequency(Url::CHANGE_FREQUENCY_WEEKLY)
                                ->setPriority(0.8)
                        );
                    }
                });

            return $sitemap;
        });
    }

    public function categories(): Responsable
    {
        return Cache::remember('sitemap.categories', self::CACHE_TTL_SECONDS, function () {
            $sitemap = Sitemap::create();

            Category::query()
                ->where('is_active', true)
                ->orderBy('id')
                ->each(function (Category $category) use ($sitemap) {
                    $sitemap->add(
                        Url::create(route('category.show', $category))
                            ->setLastModificationDate($category->updated_at)
                            ->setChangeFrequency(Url::CHANGE_FREQUENCY_WEEKLY)
                            ->setPriority(0.7)
                    );
                });

            return $sitemap;
        });
    }

    public function pages(): Responsable
    {
        return Cache::remember('sitemap.pages', self::CACHE_TTL_SECONDS, function () {
            return Sitemap::create()
                ->add(Url::create(route('home'))->setChangeFrequency(Url::CHANGE_FREQUENCY_DAILY)->setPriority(1.0))
                ->add(Url::create(route('shop'))->setChangeFrequency(Url::CHANGE_FREQUENCY_DAILY)->setPriority(0.9))
                ->add(Url::create(route('faq'))->setChangeFrequency(Url::CHANGE_FREQUENCY_MONTHLY)->setPriority(0.5))
                ->add(collect(PolicyPages::links())->keys()->map(
                    fn (string $name) => Url::create(route($name))->setChangeFrequency(Url::CHANGE_FREQUENCY_YEARLY)->setPriority(0.3)
                )->all());
        });
    }
}
