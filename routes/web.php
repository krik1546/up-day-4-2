<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\CabinetController;
use App\Http\Controllers\ApplicationController;
use App\Http\Controllers\AdminController;

Route::get('/', function () {
    if (session('is_admin')) {
        return redirect()->route('admin.panel');
    }
    return auth()->check() ? redirect()->route('cabinet') : redirect()->route('login');
});

Route::get('/register', [AuthController::class, 'showRegister'])->name('register');
Route::post('/register', [AuthController::class, 'register']);

Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
Route::post('/login', [AuthController::class, 'login']);
Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

Route::get('/cabinet', [CabinetController::class, 'index'])->name('cabinet');
Route::post('/reviews', [CabinetController::class, 'storeReview'])->name('reviews.store');

Route::get('/apply', [ApplicationController::class, 'create'])->name('apply');
Route::post('/apply', [ApplicationController::class, 'store'])->name('apply.store');

Route::get('/admin', [AdminController::class, 'index'])->name('admin.panel');
Route::post('/admin/applications/{id}/status', [AdminController::class, 'updateStatus'])->name('admin.status');
