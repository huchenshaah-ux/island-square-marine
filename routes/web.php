<?php

use App\Http\Controllers\Admin\AuthController;
use App\Http\Controllers\Admin\BlogAdminController;
use App\Http\Controllers\Admin\ContactAdminController;
use App\Http\Controllers\Admin\DashboardController;
use App\Http\Controllers\Admin\ProjectAdminController;
use App\Http\Controllers\Admin\QuotationAdminController;
use App\Http\Controllers\Admin\ServiceAdminController;
use App\Http\Controllers\Admin\TestimonialAdminController;
use App\Http\Controllers\Admin\TimelineAdminController;
use App\Http\Controllers\ContactController;
use App\Http\Controllers\PageController;
use App\Http\Controllers\QuotationController;
use Illuminate\Support\Facades\Route;

// Frontend Routes
Route::get('/', [PageController::class, 'home'])->name('home');
Route::get('/about-us', [PageController::class, 'about'])->name('about');
Route::get('/services', [PageController::class, 'services'])->name('services');
Route::get('/services/{slug}', [PageController::class, 'serviceShow'])->name('services.show');
Route::get('/projects', [PageController::class, 'projects'])->name('projects');
Route::get('/projects/{slug}', [PageController::class, 'projectShow'])->name('projects.show');
Route::get('/our-journey', [PageController::class, 'journey'])->name('journey');
Route::get('/testimonials', [PageController::class, 'testimonials'])->name('testimonials');
Route::get('/news', [PageController::class, 'news'])->name('news');
Route::get('/news/{slug}', [PageController::class, 'newsShow'])->name('news.show');

Route::get('/request-quotation', [QuotationController::class, 'create'])->name('quotation');
Route::post('/request-quotation', [QuotationController::class, 'store'])->name('quotation.store');
Route::get('/track-quotation/{reference?}', [QuotationController::class, 'track'])->name('quotation.track');
Route::post('/track-quotation', [QuotationController::class, 'trackSearch'])->name('quotation.track.search');

Route::get('/contact-us', [ContactController::class, 'index'])->name('contact');
Route::post('/contact-us', [ContactController::class, 'store'])->name('contact.store');

Route::get('/language/{locale}', [PageController::class, 'switchLocale'])->name('locale.switch');

// Admin Routes
Route::prefix('admin')->name('admin.')->group(function () {
    Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
    Route::post('/login', [AuthController::class, 'login'])->name('login.post');

    Route::middleware(['auth', 'admin'])->group(function () {
        Route::post('/logout', [AuthController::class, 'logout'])->name('logout');
        Route::get('/', [DashboardController::class, 'index'])->name('dashboard');

        Route::resource('projects', ProjectAdminController::class)->except(['show']);
        Route::resource('services', ServiceAdminController::class)->except(['show']);
        Route::resource('blog', BlogAdminController::class)->except(['show'])->parameters(['blog' => 'blog']);
        Route::resource('testimonials', TestimonialAdminController::class)->except(['show']);
        Route::resource('timeline', TimelineAdminController::class)->except(['show'])->parameters(['timeline' => 'timeline']);

        Route::get('quotations', [QuotationAdminController::class, 'index'])->name('quotations.index');
        Route::get('quotations/{quotation}', [QuotationAdminController::class, 'show'])->name('quotations.show');
        Route::put('quotations/{quotation}', [QuotationAdminController::class, 'update'])->name('quotations.update');
        Route::delete('quotations/{quotation}', [QuotationAdminController::class, 'destroy'])->name('quotations.destroy');

        Route::get('contacts', [ContactAdminController::class, 'index'])->name('contacts.index');
        Route::get('contacts/{contact}', [ContactAdminController::class, 'show'])->name('contacts.show');
        Route::delete('contacts/{contact}', [ContactAdminController::class, 'destroy'])->name('contacts.destroy');
    });
});
