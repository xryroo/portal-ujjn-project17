<?php

use App\Http\Controllers\Admin\FaqCategoryController;
use App\Http\Controllers\Admin\FaqController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\PortalController;
use Illuminate\Support\Facades\Route;

// Halaman Publik Portal UJJN
Route::get('/', [PortalController::class, 'index'])->name('home');

// Autentikasi Admin
Route::middleware('guest')->group(function () {
    Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
    Route::post('/login', [AuthController::class, 'login'])->name('login.attempt');
});

Route::post('/logout', [AuthController::class, 'logout'])
    ->middleware('auth')
    ->name('logout');

// Panel CRUD Admin (dilindungi middleware auth)
Route::middleware('auth')
    ->prefix('admin')
    ->name('admin.')
    ->group(function () {
        Route::get('/', function () {
            return redirect()->route('admin.faqs.index');
        })->name('dashboard');

        Route::resource('faq-categories', FaqCategoryController::class)->except(['show']);
        Route::resource('faqs', FaqController::class)->except(['show']);
    });
