<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AktivitasController;
use App\Http\Controllers\SesiController;
use App\Http\Controllers\AdminController;
use App\Http\Controllers\BerandaController;
use App\Http\Controllers\DataDiriController;
use App\Http\Controllers\KontakController;
use App\Http\Controllers\ProfileController;

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
*/

// Halaman utama & statis
Route::get('/', [BerandaController::class, 'index']);
Route::get('/data', [DataDiriController::class, 'index']);
Route::get('/kontak', [KontakController::class, 'index']);
Route::post('/kontak/kirim', [KontakController::class, 'kirim'])->name('kontak.kirim');
Route::get('/profile', [ProfileController::class, 'index']);

// Aktivitas (CRUD otomatis)
Route::resource('aktivitas', AktivitasController::class)->names([
    'index' => 'aktivitas.index',
    'create' => 'aktivitas.create',
    'store' => 'aktivitas.store',
    'edit' => 'aktivitas.edit',
    'update' => 'aktivitas.update',
    'destroy' => 'aktivitas.destroy',
    'show' => 'aktivitas.show',
]);
