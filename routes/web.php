<?php

use App\Http\Controllers\Admin;
use App\Http\Controllers\SiteController;
use App\Http\Middleware\TrackPageView;
use Illuminate\Support\Facades\Route;

// Public site
Route::middleware(TrackPageView::class)->group(function () {
    Route::get('/', [SiteController::class, 'home'])->name('home');
    Route::get('/work', [SiteController::class, 'projects'])->name('projects.index');
    Route::get('/work/{project:slug}', [SiteController::class, 'show'])->name('projects.show');
    Route::get('/p/{project:share_token}', [SiteController::class, 'share'])->name('projects.share');
    Route::get('/about', [SiteController::class, 'about'])->name('about');
    Route::get('/contact', [SiteController::class, 'contact'])->name('contact');
});
Route::post('/unlock/{project:share_token}', [SiteController::class, 'unlock'])->middleware('throttle:10,1')->name('projects.unlock');
Route::post('/contact', [SiteController::class, 'sendContact'])->middleware('throttle:5,1')->name('contact.send');

// Admin
Route::prefix('admin')->name('admin.')->group(function () {
    Route::get('login', [Admin\AuthController::class, 'create'])->name('login')->middleware('guest');
    Route::post('login', [Admin\AuthController::class, 'store'])->middleware(['guest', 'throttle:5,1']);

    Route::middleware('auth')->group(function () {
        Route::post('logout', [Admin\AuthController::class, 'destroy'])->name('logout');
        Route::get('/', Admin\DashboardController::class)->name('dashboard');

        Route::post('projects/reorder', [Admin\ProjectController::class, 'reorder'])->name('projects.reorder');
        Route::resource('projects', Admin\ProjectController::class)->except('show');
        Route::delete('projects/{project}/images/{image}', [Admin\ProjectController::class, 'destroyImage'])->name('projects.images.destroy');

        Route::get('settings', [Admin\SettingsController::class, 'edit'])->name('settings.edit');
        Route::post('settings/preset', [Admin\SettingsController::class, 'preset'])->name('settings.preset');
        Route::put('settings', [Admin\SettingsController::class, 'update'])->name('settings.update');

        Route::resource('entries', Admin\EntryController::class)->except('show');

        Route::get('export', [Admin\ExportController::class, 'index'])->name('export.index');
        Route::get('export/print', [Admin\ExportController::class, 'print'])->name('export.print');
        Route::get('backup', Admin\BackupController::class)->name('backup');

        Route::get('messages', [Admin\MessageController::class, 'index'])->name('messages.index');
        Route::delete('messages/{message}', [Admin\MessageController::class, 'destroy'])->name('messages.destroy');

        Route::put('account', [Admin\AuthController::class, 'updatePassword'])->name('account.update');
    });
});
