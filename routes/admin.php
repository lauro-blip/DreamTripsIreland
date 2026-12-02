<?php

use App\Http\Controllers\Admin\AuthController;
use App\Http\Controllers\Admin\DashboardController;
use App\Http\Controllers\Admin\DesignController;
use App\Http\Controllers\Admin\EnquiryAdminController;
use App\Http\Controllers\Admin\GhlController;
use App\Http\Controllers\Admin\MediaController;
use App\Http\Controllers\Admin\MenuController;
use App\Http\Controllers\Admin\PageAdminController;
use App\Http\Controllers\Admin\QuizController;
use App\Http\Controllers\Admin\ResourceController;
use App\Http\Controllers\Admin\SettingsController;
use App\Http\Controllers\Admin\SheetsController;
use App\Http\Controllers\Admin\TrustController;
use App\Http\Controllers\Admin\UserController;
use App\Http\Middleware\AdminRole;
use Illuminate\Support\Facades\Route;

Route::prefix('admin')->name('admin.')->middleware('admin.noindex')->group(function () {
    Route::middleware('guest:admin')->group(function () {
        Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
        Route::post('/login', [AuthController::class, 'login'])->middleware('throttle:admin-login')->name('login.attempt');
    });

    // Signed in + allowed for the user's role (App\Support\Roles; unlisted routes are Admin only).
    Route::middleware(['auth:admin', AdminRole::class])->group(function () {
        Route::post('/logout', [AuthController::class, 'logout'])->name('logout');
        Route::get('/', DashboardController::class)->name('dashboard');

        // Enquiries
        Route::get('/enquiries', [EnquiryAdminController::class, 'index'])->name('enquiries.index');
        Route::get('/enquiries/export', [EnquiryAdminController::class, 'export'])->name('enquiries.export');
        Route::get('/enquiries/{enquiry}', [EnquiryAdminController::class, 'show'])->name('enquiries.show');
        Route::patch('/enquiries/{enquiry}', [EnquiryAdminController::class, 'update'])->name('enquiries.update');
        Route::post('/enquiries/{enquiry}/notes', [EnquiryAdminController::class, 'note'])->name('enquiries.note');
        Route::post('/enquiries/{enquiry}/retry-ghl', [EnquiryAdminController::class, 'retryGhl'])->name('enquiries.retry');
        Route::post('/enquiries/{enquiry}/retry-sheet', [EnquiryAdminController::class, 'retrySheet'])->name('enquiries.sheet-retry');
        Route::delete('/enquiries/{enquiry}', [EnquiryAdminController::class, 'destroy'])->name('enquiries.destroy');

        // Pages (page builder, live preview, history)
        Route::get('/pages', [PageAdminController::class, 'index'])->name('pages.index');
        Route::get('/pages/create', [PageAdminController::class, 'create'])->name('pages.create');
        Route::post('/pages', [PageAdminController::class, 'store'])->name('pages.store');
        Route::post('/pages/preview', [PageAdminController::class, 'preview'])->name('pages.preview.new');
        Route::get('/pages/{page}/edit', [PageAdminController::class, 'edit'])->name('pages.edit');
        Route::put('/pages/{page}', [PageAdminController::class, 'update'])->name('pages.update');
        Route::delete('/pages/{page}', [PageAdminController::class, 'destroy'])->name('pages.destroy');
        Route::post('/pages/{page}/duplicate', [PageAdminController::class, 'duplicate'])->name('pages.duplicate');
        Route::post('/pages/{page}/preview', [PageAdminController::class, 'preview'])->name('pages.preview');
        Route::post('/pages/{page}/revisions/{revision}/restore', [PageAdminController::class, 'restore'])->name('pages.restore');

        // Menus, design, media
        Route::get('/menus', [MenuController::class, 'edit'])->name('menus.edit');
        Route::put('/menus', [MenuController::class, 'update'])->name('menus.update');
        Route::post('/menus/reset', [MenuController::class, 'reset'])->name('menus.reset');
        Route::get('/design', [DesignController::class, 'edit'])->name('design.edit');
        Route::put('/design', [DesignController::class, 'update'])->name('design.update');
        Route::match(['post', 'put'], '/design/preview', [DesignController::class, 'preview'])->name('design.preview');
        Route::post('/design/reset', [DesignController::class, 'reset'])->name('design.reset');
        Route::get('/media', [MediaController::class, 'index'])->name('media.index');
        Route::post('/media', [MediaController::class, 'store'])->name('media.store');
        Route::patch('/media/{media}', [MediaController::class, 'update'])->name('media.update');
        Route::delete('/media/{media}', [MediaController::class, 'destroy'])->name('media.destroy');

        // Homepage quiz
        Route::get('/quiz', [QuizController::class, 'index'])->name('quiz.index');
        Route::get('/quiz/create', [QuizController::class, 'create'])->name('quiz.create');
        Route::post('/quiz', [QuizController::class, 'store'])->name('quiz.store');
        Route::post('/quiz/reset', [QuizController::class, 'reset'])->name('quiz.reset');
        Route::get('/quiz/{quiz}/edit', [QuizController::class, 'edit'])->name('quiz.edit');
        Route::put('/quiz/{quiz}', [QuizController::class, 'update'])->name('quiz.update');
        Route::delete('/quiz/{quiz}', [QuizController::class, 'destroy'])->name('quiz.destroy');
        Route::post('/quiz/{quiz}/move/{dir}', [QuizController::class, 'move'])->where('dir', 'up|down')->name('quiz.move');
        Route::post('/quiz/{quiz}/toggle', [QuizController::class, 'toggle'])->name('quiz.toggle');
        Route::get('/quiz/{quiz}/options', [QuizController::class, 'options'])->name('quiz.options');
        Route::post('/quiz/{quiz}/options/{option?}', [QuizController::class, 'saveOption'])->name('quiz.options.save');
        Route::delete('/quiz/{quiz}/options/{option}', [QuizController::class, 'deleteOption'])->name('quiz.options.delete');
        Route::post('/quiz/{quiz}/options/{option}/move/{dir}', [QuizController::class, 'moveOption'])->where('dir', 'up|down')->name('quiz.options.move');

        // Settings and integrations (Admin role only)
        Route::get('/settings', [SettingsController::class, 'edit'])->name('settings.edit');
        Route::put('/settings', [SettingsController::class, 'update'])->name('settings.update');
        Route::get('/trust', [TrustController::class, 'edit'])->name('trust.edit');
        Route::put('/trust', [TrustController::class, 'update'])->name('trust.update');
        Route::get('/ghl', [GhlController::class, 'edit'])->name('ghl.edit');
        Route::put('/ghl', [GhlController::class, 'update'])->middleware('throttle:10,1')->name('ghl.update');
        Route::post('/ghl/test', [GhlController::class, 'test'])->middleware('throttle:10,1')->name('ghl.test');
        Route::post('/ghl/setup', [GhlController::class, 'setup'])->middleware('throttle:5,1')->name('ghl.setup');
        Route::get('/sheets', [SheetsController::class, 'edit'])->name('sheets.edit');
        Route::put('/sheets', [SheetsController::class, 'update'])->name('sheets.update');
        Route::post('/sheets/test', [SheetsController::class, 'test'])->middleware('throttle:10,1')->name('sheets.test');
        Route::get('/users', [UserController::class, 'index'])->name('users.index');
        Route::get('/users/create', [UserController::class, 'create'])->name('users.create');
        Route::post('/users', [UserController::class, 'store'])->name('users.store');
        Route::get('/users/{user}/edit', [UserController::class, 'edit'])->name('users.edit');
        Route::put('/users/{user}', [UserController::class, 'update'])->name('users.update');
        Route::delete('/users/{user}', [UserController::class, 'destroy'])->name('users.destroy');

        // Generic resources: packages, categories, destinations, faqs, testimonials, posts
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
