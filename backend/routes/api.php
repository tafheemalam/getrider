<?php

use App\Http\Controllers\Api\V1\ContactInquiryController;
use App\Http\Controllers\Api\V1\SiteController;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| Public API (v1)
|--------------------------------------------------------------------------
| Versioned so future phases (bookings, riders, tracking) can add /v2 or new
| resources without breaking the website.
*/
Route::prefix('v1')->name('api.v1.')->group(function () {
    Route::get('site', [SiteController::class, 'show'])->middleware('throttle:120,1')->name('site');
    Route::post('contact', [ContactInquiryController::class, 'store'])->middleware('throttle:contact')->name('contact.store');
});
