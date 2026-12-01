<?php

use App\Http\Controllers\EnquiryController;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\PackageController;
use App\Http\Controllers\PageController;
use App\Http\Controllers\PostController;
use App\Http\Controllers\SeoController;
use Illuminate\Support\Facades\Route;

/*
| Public site. URLs mirror the original WordPress permalinks (with trailing slashes)
| so existing links, ads and search rankings keep working.
*/

Route::get('/', HomeController::class)->name('home');

Route::post('/enquiries', [EnquiryController::class, 'store'])->middleware('throttle:enquiries')->name('enquiries.store');

Route::get('/sitemap.xml', [SeoController::class, 'sitemap'])->name('sitemap');
Route::get('/robots.txt', [SeoController::class, 'robots'])->name('robots');

// Packages
Route::get('/tours/', [PackageController::class, 'index'])->name('packages.index');
Route::get('/package/{slug}/', [PackageController::class, 'show'])->where('slug', '[a-z0-9\-]+')->name('packages.show');

// Blog
Route::get('/blogs/', [PostController::class, 'index'])->name('posts.index');
Route::get('/category/{path}/', [PostController::class, 'category'])->where('path', '[a-z0-9\-/]+')->name('posts.category');

// Legacy aliases that the live site links to
Route::redirect('/home/', '/', 301);
Route::redirect('/women-tours/', '/tours-for-women/', 301);
Route::redirect('/senior-tours/', '/tours-for-seniors/', 301);
Route::redirect('/tours-for-senior/', '/tours-for-seniors/', 301);
Route::redirect('/contact/', '/contact-us/', 301);
Route::redirect('/get-quote/', '/contact-us/', 301);

require __DIR__.'/admin.php';

// Designed/text pages by slug, then blog posts by slug (WordPress-style /post-slug/)
Route::get('/{slug}/', [PageController::class, 'show'])->where('slug', '[a-z0-9\-]+')->name('pages.show');
