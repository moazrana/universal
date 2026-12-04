<?php

use App\Http\Controllers\Admin\BrandController as AdminBrandController;
use App\Http\Controllers\Admin\CategoryController as AdminCategoryController;
use App\Http\Controllers\Admin\ContactMessageController as AdminContactMessageController;
use App\Http\Controllers\Admin\DashboardController as AdminDashboardController;
use App\Http\Controllers\Admin\OrderController as AdminOrderController;
use App\Http\Controllers\Admin\PaymentSettingsController as AdminPaymentSettingsController;
use App\Http\Controllers\Admin\ProductController as AdminProductController;
use App\Http\Controllers\Admin\ProductImageController as AdminProductImageController;
use App\Http\Controllers\Admin\ProductImportController as AdminProductImportController;
use App\Http\Controllers\Admin\RedirectController as AdminRedirectController;
use App\Http\Controllers\CartController;
use App\Http\Controllers\CheckoutController;
use App\Http\Controllers\ContactController;
use App\Http\Controllers\FaqController;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\LlmsTxtController;
use App\Http\Controllers\MetaCatalogFeedController;
use App\Http\Controllers\PolicyController;
use App\Http\Controllers\ProductController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\RobotsTxtController;
use App\Http\Controllers\SearchController;
use App\Http\Controllers\ShopController;
use App\Http\Controllers\SitemapController;
use App\Http\Controllers\Webhooks\SafepayWebhookController;
use App\Models\Redirect;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

Route::get('/', [HomeController::class, 'index'])->name('home');

// Implicit route-model-binding failures (old/removed slugs) match the route
// pattern but not a model, so they never reach Route::fallback — check the
// redirects table here instead of letting them 404 outright (spec §9.1:
// "never 404 a product; redirect to category or replacement").
$redirectOrMissing = function (Request $request) {
    if ($redirect = Redirect::target($request->path())) {
        return redirect($redirect->to_path, $redirect->status_code);
    }

    abort(404);
};

Route::get('/shop', [ShopController::class, 'index'])->name('shop');
Route::get('/category/{category:slug}', [ShopController::class, 'category'])->name('category.show')->missing($redirectOrMissing);
Route::get('/product/{product:slug}', [ProductController::class, 'show'])->name('product.show')->missing($redirectOrMissing);
Route::get('/product/{product:slug}/msds', [ProductController::class, 'msds'])->name('product.msds')->missing($redirectOrMissing);
Route::get('/search', [SearchController::class, 'index'])->name('search');
Route::get('/faq', [FaqController::class, 'index'])->name('faq');
Route::get('/privacy-policy', [PolicyController::class, 'privacy'])->name('policies.privacy');
Route::get('/terms', [PolicyController::class, 'terms'])->name('policies.terms');
Route::get('/returns-policy', [PolicyController::class, 'returns'])->name('policies.returns');
Route::get('/delivery-policy', [PolicyController::class, 'delivery'])->name('policies.delivery');
Route::post('/contact', [ContactController::class, 'store'])->middleware('throttle:5,10')->name('contact.store');
Route::get('/robots.txt', [RobotsTxtController::class, 'index'])->name('robots-txt');
Route::get('/llms.txt', [LlmsTxtController::class, 'index'])->name('llms-txt');
Route::get('/feeds/meta-catalog.csv', [MetaCatalogFeedController::class, 'index'])->name('feeds.meta-catalog');

Route::get('/sitemap.xml', [SitemapController::class, 'index'])->name('sitemap.index');
Route::get('/sitemap-products.xml', [SitemapController::class, 'products'])->name('sitemap.products');
Route::get('/sitemap-categories.xml', [SitemapController::class, 'categories'])->name('sitemap.categories');
Route::get('/sitemap-pages.xml', [SitemapController::class, 'pages'])->name('sitemap.pages');

Route::prefix('cart')->name('cart.')->group(function () {
    Route::get('/', [CartController::class, 'index'])->name('index');
    Route::post('items', [CartController::class, 'store'])->name('items.store');
    Route::patch('items/{item}', [CartController::class, 'update'])->name('items.update');
    Route::delete('items/{item}', [CartController::class, 'destroy'])->name('items.destroy');
    Route::post('coupon', [CartController::class, 'applyCoupon'])->name('coupon.store');
    Route::delete('coupon', [CartController::class, 'removeCoupon'])->name('coupon.destroy');
});

Route::prefix('checkout')->name('checkout.')->group(function () {
    Route::get('/', [CheckoutController::class, 'show'])->name('show');
    Route::post('/', [CheckoutController::class, 'store'])->name('store');
    Route::get('confirmation/{order}', [CheckoutController::class, 'confirmation'])->name('confirmation');
});

Route::post('webhooks/safepay', [SafepayWebhookController::class, 'handle'])->name('webhooks.safepay');

Route::get('/dashboard', function (Request $request) {
    if ($request->user()->hasAnyRole(['admin', 'manager', 'staff'])) {
        return redirect()->route('admin.dashboard');
    }

    return view('dashboard');
})->middleware(['auth', 'verified'])->name('dashboard');

Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

Route::middleware(['auth', 'verified', 'role:admin|manager|staff'])
    ->prefix('admin')
    ->name('admin.')
    ->group(function () {
        Route::get('/', [AdminDashboardController::class, 'index'])->name('dashboard');

        Route::resource('categories', AdminCategoryController::class)->except('show');
        Route::resource('brands', AdminBrandController::class)->except('show');
        Route::get('products/import', [AdminProductImportController::class, 'create'])->name('products.import');
        Route::post('products/import', [AdminProductImportController::class, 'store'])->name('products.import.store');
        Route::resource('products', AdminProductController::class)->except('show');
        Route::post('products/{product}/images', [AdminProductImageController::class, 'store'])->name('products.images.store');
        Route::delete('products/{product}/images/{image}', [AdminProductImageController::class, 'destroy'])->name('products.images.destroy');

        Route::get('orders', [AdminOrderController::class, 'index'])->name('orders.index');
        Route::get('orders/{order}', [AdminOrderController::class, 'show'])->name('orders.show');
        Route::patch('orders/{order}', [AdminOrderController::class, 'update'])->name('orders.update');
        Route::get('orders/{order}/invoice', [AdminOrderController::class, 'invoice'])->name('orders.invoice');

        Route::get('messages', [AdminContactMessageController::class, 'index'])->name('contact-messages.index');
        Route::get('messages/{contactMessage}', [AdminContactMessageController::class, 'show'])->name('contact-messages.show');
        Route::delete('messages/{contactMessage}', [AdminContactMessageController::class, 'destroy'])->name('contact-messages.destroy');

        Route::get('redirects', [AdminRedirectController::class, 'index'])->name('redirects.index');
        Route::post('redirects', [AdminRedirectController::class, 'store'])->name('redirects.store');
        Route::delete('redirects/{redirect}', [AdminRedirectController::class, 'destroy'])->name('redirects.destroy');

        // Payment gateway keys are more sensitive than day-to-day catalog/order
        // work, so this is admin-only even though the rest of /admin allows
        // manager|staff.
        Route::middleware('role:admin')->prefix('settings')->name('settings.')->group(function () {
            Route::get('payments', [AdminPaymentSettingsController::class, 'edit'])->name('payments.edit');
            Route::patch('payments', [AdminPaymentSettingsController::class, 'update'])->name('payments.update');
        });
    });

require __DIR__.'/auth.php';

// Last resort: no route matched. Check the admin-managed redirects table
// (spec §9.1 — "never 404 a product; redirect to category or replacement")
// before falling through to the custom 404 page.
Route::fallback(function (Request $request) {
    $redirect = Redirect::target($request->path());

    if ($redirect) {
        return redirect($redirect->to_path, $redirect->status_code);
    }

    abort(404);
});
