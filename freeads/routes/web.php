<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\IndexController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\AdvertisementController;

// route pour l'index
Route::get('/', [IndexController::class, 'showIndex']);

// routes pour le register
Route::get('/register', [AuthController::class, 'showRegister'])->name('register');
Route::post('/register', [AuthController::class, 'register']);

//routes pour le login
Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
Route::post('/login', [AuthController::class, 'login']);

Route::post('/logout',[AuthController::class, 'logout'])->name('logout');

// routes pour les annonces (publiques)
Route::get('/advertisements', [AdvertisementController::class, 'index'])->name('advertisements.index');
Route::get('/advertisements/{advertisement}', [AdvertisementController::class, 'show'])->name('advertisements.show');

// routes protegées
Route::middleware('auth')->group(function () {
    Route::get('/home', function() {
        return view('home');
    })->name('home');
    
    // Routes pour les annonces (protégées)
    Route::get('/advertisements/create', [AdvertisementController::class, 'create'])->name('advertisements.create');
    Route::post('/advertisements', [AdvertisementController::class, 'store'])->name('advertisements.store');
    Route::get('/advertisements/{advertisement}/edit', [AdvertisementController::class, 'edit'])->name('advertisements.edit');
    Route::put('/advertisements/{advertisement}', [AdvertisementController::class, 'update'])->name('advertisements.update');
    Route::delete('/advertisements/{advertisement}', [AdvertisementController::class, 'destroy'])->name('advertisements.destroy');
    Route::get('/my-advertisements', [AdvertisementController::class, 'myAdvertisements'])->name('advertisements.my');
});

Route::middleware('auth')->group(function () {
    Route::get('/profile', function() {
        return view('profile');
    })->name('profile');
    
});