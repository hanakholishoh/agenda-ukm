<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AgendaController;
use App\Http\Controllers\JenisAgendaController;

// Halaman utama
Route::get('/', function () {
    return redirect()->route('agenda.beranda');
});

// Halaman beranda
Route::get('/beranda', [AgendaController::class, 'home'])
    ->name('agenda.beranda');

// Menampilkan daftar agenda
Route::get('/agenda', [AgendaController::class, 'index'])
    ->name('agenda.index');

// Form tambah agenda
Route::get('/agenda/create', [AgendaController::class, 'create'])
    ->name('agenda.create');

// Menyimpan agenda baru
Route::post('/agenda', [AgendaController::class, 'store'])
    ->name('agenda.store');

// Form edit agenda
Route::get('/agenda/{kode}/edit', [AgendaController::class, 'edit'])
    ->name('agenda.edit');

// Memperbarui agenda
Route::put('/agenda/{kode}', [AgendaController::class, 'update'])
    ->name('agenda.update');

// Menghapus agenda
Route::delete('/agenda/{kode}', [AgendaController::class, 'destroy'])
    ->name('agenda.destroy');

// Menampilkan detail agenda
Route::get('/agenda/{kode}', [AgendaController::class, 'show'])
    ->name('agenda.show');

// Menghapus jenis agenda
Route::delete('/jenis-agenda/{id}', [JenisAgendaController::class, 'destroy'])
    ->name('jenis-agenda.destroy');
