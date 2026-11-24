<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AgendaController;

// Halaman utama
Route::get('/', function () {
    return redirect()->route('agenda.beranda');
});

// Halaman Beranda
Route::get('/beranda', [AgendaController::class, 'home'])
    ->name('agenda.beranda');

// 1. Menampilkan daftar agenda
Route::get('/agenda', [AgendaController::class, 'index'])
    ->name('agenda.index');

// 2. Menampilkan form tambah agenda
Route::get('/agenda/create', [AgendaController::class, 'create'])
    ->name('agenda.create');

// 3. Menyimpan agenda baru
Route::post('/agenda', [AgendaController::class, 'store'])
    ->name('agenda.store');

// 4. Menampilkan form edit agenda
Route::get('/agenda/{kode}/edit', [AgendaController::class, 'edit'])
    ->name('agenda.edit');

// 5. Menampilkan detail agenda
Route::get('/agenda/{kode}', [AgendaController::class, 'show'])
    ->name('agenda.show');

// 6. Memperbarui agenda
Route::put('/agenda/{kode}', [AgendaController::class, 'update'])
    ->name('agenda.update');

// 7. Menghapus agenda
Route::delete('/agenda/{kode}', [AgendaController::class, 'destroy'])
    ->name('agenda.destroy');

