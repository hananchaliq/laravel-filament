<?php

use App\Http\Controllers\AuthController;
use App\Http\Controllers\ProfileController;
use Illuminate\Support\Facades\Route;

// Tambahkan ini di paling atas daftar route


// Route untuk halaman profil
Route::get('/profile', [ProfileController::class, 'index'])->name('profile');

Route::get('/', function () {
    return view('welcome');
});



