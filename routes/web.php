<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\WargaController;
use App\Http\Controllers\RiwayatBantuanController;
use App\Http\Controllers\ProgramBantuanController;

Route::get('/', [WargaController::class, 'index'])->name('warga.index');

// Route Warga
Route::resource('warga', WargaController::class);

// Route Riwayat Bantuan
Route::get('/riwayat/create', [RiwayatBantuanController::class, 'create'])->name('riwayat.create');
Route::post('/riwayat', [RiwayatBantuanController::class, 'store'])->name('riwayat.store');
Route::get('/riwayat/{warga}', [RiwayatBantuanController::class, 'index'])->name('riwayat.index');
Route::patch('/riwayat/{riwayat}/toggle', [RiwayatBantuanController::class, 'toggleStatus'])->name('riwayat.toggle');
Route::delete('/riwayat/{riwayat}', [RiwayatBantuanController::class, 'destroy'])->name('riwayat.destroy');

// Route Program Bantuan
Route::resource('program', ProgramBantuanController::class);
Route::get('/program', [ProgramBantuanController::class, 'index'])->name('program.index');
Route::get('/program/create', [ProgramBantuanController::class, 'create'])->name('program.create');
Route::post('/program', [ProgramBantuanController::class, 'store'])->name('program.store');
