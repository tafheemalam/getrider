<?php

use App\Http\Controllers\Admin;
use App\Http\Controllers\Admin\Auth\LoginController;
use App\Http\Controllers\Admin\Auth\PasswordResetController;
use App\Http\Controllers\SiteController;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| Public website
|--------------------------------------------------------------------------
| The one-page React site is served from "/" with server-rendered SEO tags.
*/
Route::get('/', [SiteController::class, 'home'])->name('home');
Route::get('/sitemap.xml', [SiteController::class, 'sitemap'])->name('sitemap');
Route::get('/robots.txt', [SiteController::class, 'robots'])->name('robots');

/*
|--------------------------------------------------------------------------
| Admin panel (CMS)
|--------------------------------------------------------------------------
*/
Route::prefix('admin')->name('admin.')->group(function () {

    Route::middleware('guest')->group(function () {
        Route::get('login', [LoginController::class, 'create'])->name('login');
        Route::post('login', [LoginController::class, 'store'])->name('login.store');

        Route::get('forgot-password', [PasswordResetController::class, 'request'])->name('password.request');
        Route::post('forgot-password', [PasswordResetController::class, 'email'])
            ->middleware('throttle:5,1')->name('password.email');
        Route::get('reset-password/{token}', [PasswordResetController::class, 'edit'])->name('password.reset');
        Route::post('reset-password', [PasswordResetController::class, 'update'])
            ->middleware('throttle:5,1')->name('password.update');
    });

    Route::middleware(['auth', 'role:admin'])->group(function () {
        Route::post('logout', [LoginController::class, 'destroy'])->name('logout');

        Route::get('/', Admin\DashboardController::class)->name('dashboard');

        Route::get('profile', [Admin\ProfileController::class, 'edit'])->name('profile.edit');
        Route::put('profile', [Admin\ProfileController::class, 'update'])->name('profile.update');
        Route::put('profile/password', [Admin\ProfileController::class, 'password'])->name('profile.password');

        Route::get('settings/{group}', [Admin\SettingsController::class, 'edit'])
            ->whereIn('group', ['general', 'social', 'footer', 'config'])->name('settings.edit');
        Route::put('settings/{group}', [Admin\SettingsController::class, 'update'])
            ->whereIn('group', ['general', 'social', 'footer', 'config'])->name('settings.update');

        Route::get('homepage', [Admin\HomepageSectionController::class, 'index'])->name('sections.index');
        Route::get('homepage/{section:key}', [Admin\HomepageSectionController::class, 'edit'])->name('sections.edit');
        Route::put('homepage/{section:key}', [Admin\HomepageSectionController::class, 'update'])->name('sections.update');

        Route::patch('services/{service}/toggle', [Admin\ServiceController::class, 'toggle'])->name('services.toggle');
        Route::patch('services/{service}/move', [Admin\ServiceController::class, 'move'])->name('services.move');
        Route::resource('services', Admin\ServiceController::class)->except('show');

        Route::patch('testimonials/{testimonial}/toggle', [Admin\TestimonialController::class, 'toggle'])->name('testimonials.toggle');
        Route::resource('testimonials', Admin\TestimonialController::class)->except('show');

        Route::resource('inquiries', Admin\ContactInquiryController::class)
            ->only(['index', 'show', 'update', 'destroy'])
            ->parameters(['inquiries' => 'inquiry']);

        Route::get('seo/{page?}', [Admin\SeoController::class, 'edit'])->name('seo.edit');
        Route::put('seo/{page?}', [Admin\SeoController::class, 'update'])->name('seo.update');
    });
});
