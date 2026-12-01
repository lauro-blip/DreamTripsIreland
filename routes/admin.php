<?php
// Admin routes are defined in Phase 6.
use Illuminate\Support\Facades\Route;
Route::get('/admin/login', fn () => abort(503))->name('admin.login');
Route::get('/admin', fn () => abort(503))->name('admin.dashboard');
