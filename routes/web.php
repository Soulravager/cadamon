<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Web\Auth\UserAuthController;
use App\Http\Controllers\Web\Auth\AdminAuthController;
use App\Http\Controllers\Web\FaqController;
use App\Http\Controllers\Web\AdminController;

// Public Pages
Route::get('/', fn() => view('home'))->name('home');
Route::view('/faq', 'faq')->name('faq');
Route::view('/story', 'history')->name('history');
Route::view('/contacts', 'contact')->name('contact');
Route::get('/faq', [FaqController::class, 'showFaq'])->name('faq');


// USER PAGES
Route::middleware('guest:web')->group(function () {
    Route::get('/register', [UserAuthController::class, 'showRegister'])->name('user.register');
    Route::post('/register', [UserAuthController::class, 'register'])->name('user.register.post');

    Route::post('/signin', [UserAuthController::class, 'login'])->name('user.login.post');
    Route::get('/signin', [UserAuthController::class, 'showLogin'])->name('user.login');


    
});

Route::middleware('auth:web')->group(function () {
    Route::post('/logout', [UserAuthController::class, 'logout'])->name('user.logout');
});

// ADMIN PAGES
Route::prefix('admin')->name('admin.')->group(function () {
    Route::middleware('guest:admin')->group(function () {
        Route::get('/register', [AdminAuthController::class, 'showRegister'])->name('register');
        Route::post('/register', [AdminAuthController::class, 'register'])->name('register.post');

        Route::get('/login', [AdminAuthController::class, 'showLogin'])->name('login');
        Route::post('/login', [AdminAuthController::class, 'login'])->name('login.post');
    });

    Route::middleware('auth:admin')->group(function () {
        Route::get('/dashboard', [AdminController::class, 'dashboard'])->name('dashboard');  
        Route::post('/logout', [AdminAuthController::class, 'logout'])->name('logout');
    });
});

