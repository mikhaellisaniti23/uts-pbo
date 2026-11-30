<?php

use App\Http\Controllers\KeuanganController;
use Illuminate\Support\Facades\Route;

Route::redirect('/', '/keuangan');

// URI statis (/create) didefinisikan sebelum URI dinamis (/{kode})
Route::get('/keuangan', [KeuanganController::class, 'index'])->name('keuangan.index');
Route::get('/keuangan/create', [KeuanganController::class, 'create'])->name('keuangan.create');
Route::post('/keuangan', [KeuanganController::class, 'store'])->name('keuangan.store');
Route::get('/keuangan/{kode}', [KeuanganController::class, 'show'])->name('keuangan.show');
Route::get('/keuangan/{kode}/edit', [KeuanganController::class, 'edit'])->name('keuangan.edit');
Route::match(['put', 'patch'], '/keuangan/{kode}', [KeuanganController::class, 'update'])->name('keuangan.update');
Route::delete('/keuangan/{kode}', [KeuanganController::class, 'destroy'])->name('keuangan.destroy');
