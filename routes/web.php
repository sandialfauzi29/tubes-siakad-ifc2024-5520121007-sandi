<?php

use App\Http\Controllers\DosenController;
use App\Http\Controllers\MataKuliahController;
use App\Http\Controllers\MahasiswaController;
use App\Http\Controllers\JadwalController;
use App\Http\Controllers\KrsController;
use App\Http\Controllers\ProfileController;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Route;

// Halaman Awal
Route::get('/', function () {

    if (Auth::check()) {

        if (Auth::user()->role == 'admin') {
            return redirect()->route('dashboard');
        }

        if (Auth::user()->role == 'mahasiswa') {
            return redirect()->route('mahasiswa.dashboard');
        }
    }

    return view('welcome');
});

// ======================
// ADMIN
// ======================

Route::middleware(['auth', 'role:admin'])->group(function () {

    // Dashboard Admin
    Route::get('/dashboard', function () {
        return view('dashboard');
    })->name('dashboard');

    // CRUD Dosen
    Route::resource('dosen', DosenController::class);

    // CRUD Mahasiswa
    Route::resource('mahasiswa-data', MahasiswaController::class);
    // matkul
    Route::resource('mata-kuliah', MataKuliahController::class);
    Route::resource('jadwal', JadwalController::class);
    Route::resource('krs', KrsController::class);

});

// ======================
// MAHASISWA
// ======================

Route::middleware(['auth', 'role:mahasiswa'])->group(function () {

    Route::get('/mahasiswa', [MahasiswaController::class, 'dashboard'])
        ->name('mahasiswa.dashboard');

});

// ======================
// PROFILE
// ======================

Route::middleware('auth')->group(function () {

    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');

});

require __DIR__.'/auth.php';