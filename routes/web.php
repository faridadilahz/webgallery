<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\GaleryController;



Route::middleware('auth:petugas')->group(function () {
    Route::get('/dashboardgallery', [GaleryController::class, 'dashboard'])->name('dashboard.gallery');
    Route::get('/dashboardgallery/create', [GaleryController::class, 'create'])->name('galery.create');
    Route::post('/dashboardgallery', [GaleryController::class, 'store'])->name('galery.store');
});


Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
Route::post('/login', [AuthController::class, 'login']);
Route::post('/logout', [AuthController::class, 'logout'])->name('logout');
Route::resource('/galery', GaleryController::class);

Route::middleware('auth:petugas')->group(function () {
    Route::get('/dashboard', function () {
        return view('dashboard');
    });
});

// web.php
Route::get('/dashboardgalery/{id}/edit', [GaleryController::class, 'edit'])->name('galery.edit');
Route::put('/dashboardgalery/{id}', [GaleryController::class, 'update'])->name('galery.update');

// Route untuk guest (publik)
Route::get('/galery', [GaleryController::class, 'index'])->name('galery.index');