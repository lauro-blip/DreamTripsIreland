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
// The reference 301-redirects /tours/ to /tours-for-seniors/ (CONTENT_TO_CONFIRM); the package listing remains at /all-tours/.
Route::get('/tours/', fn () => redirect(u('/tours-for-seniors'), 301));
Route::get('/all-tours/', [PackageController::class, 'index'])->name('packages.index');
Route::get('/package/{slug}/', [PackageController::class, 'show'])->where('slug', '[a-z0-9\-]+')->name('packages.show');

// Blog
// /blogs/ is a content page on the reference (featured posts + categories); the full post archive stays available.
Route::get('/blogs/', fn () => app(\App\Http\Controllers\PageController::class)->show('blogs'))->name('posts.index');
Route::get('/blog-archive/', [PostController::class, 'index'])->name('posts.archive');
Route::get('/category/{path}/', [PostController::class, 'category'])->where('path', '[a-z0-9\-/]+')->name('posts.category');

// Legacy aliases that the live site links to
Route::get('/home/', fn () => redirect(u('/'), 301));
Route::get('/women-tours/', fn () => redirect(u('/tours-for-women'), 301));
Route::get('/senior-tours/', fn () => redirect(u('/tours-for-seniors'), 301));
Route::get('/tours-for-senior/', fn () => redirect(u('/tours-for-seniors'), 301));
Route::get('/contact/', fn () => redirect(u('/contact-us'), 301));
Route::get('/get-quote/', fn () => redirect(u('/contact-us'), 301));

require __DIR__.'/admin.php';

// Designed/text pages by slug, then blog posts by slug (WordPress-style /post-slug/)
Route::get('/{slug}/', [PageController::class, 'show'])->where('slug', '[a-z0-9\-]+')->name('pages.show');
