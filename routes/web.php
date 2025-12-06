<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\ProgdiController;
use App\Http\Controllers\MahasiswaController;
use App\Http\Controllers\PribadiController;
use App\Http\Controllers\HomeController; // <--- Jangan lupa import ini

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
*/

// Route Default
Route::get('/', function () {
    return redirect()->route('home.index'); // Redirect langsung ke dashboard
});

// ROUTE HOME 
Route::get('/home', [HomeController::class, 'index'])->name('home.index');

// Route Resource Lainnya
Route::resource('progdi', ProgdiController::class);
Route::resource('pribadi', PribadiController::class);
Route::resource('mahasiswa', MahasiswaController::class);

// Route Tambahan
Route::get('/search', [MahasiswaController::class, 'search'])->name('search');
Route::get('/mahasiswa/daftar/{id}', [MahasiswaController::class, 'daftar']);