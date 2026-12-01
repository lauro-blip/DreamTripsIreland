<?php

use App\Http\Controllers\Admin\AuthController;
use App\Http\Controllers\Admin\DashboardController;
use App\Http\Controllers\Admin\EnquiryAdminController;
use App\Http\Controllers\Admin\MediaController;
use App\Http\Controllers\Admin\PageAdminController;
use App\Http\Controllers\Admin\ResourceController;
use App\Http\Controllers\Admin\SettingsController;
use Illuminate\Support\Facades\Route;

Route::prefix('admin')->name('admin.')->middleware('admin.noindex')->group(function () {
    Route::middleware('guest:admin')->group(function () {
        Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
        Route::post('/login', [AuthController::class, 'login'])->middleware('throttle:admin-login')->name('login.attempt');
    });

    Route::middleware('auth:admin')->group(function () {
        Route::post('/logout', [AuthController::class, 'logout'])->name('logout');
        Route::get('/', DashboardController::class)->name('dashboard');

        Route::get('/enquiries', [EnquiryAdminController::class, 'index'])->name('enquiries.index');
        Route::get('/enquiries/export', [EnquiryAdminController::class, 'export'])->name('enquiries.export');
        Route::get('/enquiries/{enquiry}', [EnquiryAdminController::class, 'show'])->name('enquiries.show');
        Route::patch('/enquiries/{enquiry}', [EnquiryAdminController::class, 'update'])->name('enquiries.update');
        Route::post('/enquiries/{enquiry}/notes', [EnquiryAdminController::class, 'note'])->name('enquiries.note');
        Route::post('/enquiries/{enquiry}/retry-ghl', [EnquiryAdminController::class, 'retryGhl'])->name('enquiries.retry');
        Route::delete('/enquiries/{enquiry}', [EnquiryAdminController::class, 'destroy'])->name('enquiries.destroy');

        Route::get('/pages', [PageAdminController::class, 'index'])->name('pages.index');
        Route::get('/pages/{page}', [PageAdminController::class, 'edit'])->name('pages.edit');
        Route::put('/pages/{page}', [PageAdminController::class, 'update'])->name('pages.update');

        Route::get('/media', [MediaController::class, 'index'])->name('media.index');
        Route::post('/media', [MediaController::class, 'store'])->name('media.store');
        Route::patch('/media/{media}', [MediaController::class, 'update'])->name('media.update');
        Route::delete('/media/{media}', [MediaController::class, 'destroy'])->name('media.destroy');

        Route::get('/settings', [SettingsController::class, 'edit'])->name('settings.edit');
        Route::put('/settings', [SettingsController::class, 'update'])->name('settings.update');
        Route::post('/settings/test-ghl', [SettingsController::class, 'testGhl'])->name('settings.ghl');

        // generic resources: packages, categories, destinations, faqs, testimonials, posts
        $r = '(packages|categories|destinations|faqs|testimonials|posts)';
        Route::get('/{resource}', [ResourceController::class, 'index'])->where('resource', $r)->name('resource.index');
        Route::get('/{resource}/create', [ResourceController::class, 'create'])->where('resource', $r)->name('resource.create');
        Route::post('/{resource}', [ResourceController::class, 'store'])->where('resource', $r)->name('resource.store');
        Route::post('/{resource}/reorder', [ResourceController::class, 'reorder'])->where('resource', $r)->name('resource.reorder');
        Route::get('/{resource}/{id}/edit', [ResourceController::class, 'edit'])->where(['resource' => $r, 'id' => '\d+'])->name('resource.edit');
        Route::put('/{resource}/{id}', [ResourceController::class, 'update'])->where(['resource' => $r, 'id' => '\d+'])->name('resource.update');
        Route::delete('/{resource}/{id}', [ResourceController::class, 'destroy'])->where(['resource' => $r, 'id' => '\d+'])->name('resource.destroy');
        Route::post('/{resource}/{id}/duplicate', [ResourceController::class, 'duplicate'])->where(['resource' => $r, 'id' => '\d+'])->name('resource.duplicate');
        Route::post('/{resource}/{id}/toggle', [ResourceController::class, 'toggle'])->where(['resource' => $r, 'id' => '\d+'])->name('resource.toggle');
    });
});
