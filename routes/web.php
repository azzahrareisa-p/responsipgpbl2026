<?php

use App\Http\Controllers\PetaController;
use App\Http\Controllers\RuteController;
use Illuminate\Support\Facades\Route;

Route::get('/', [PetaController::class, 'index'])->name('peta');
Route::get('/data/situs', [PetaController::class, 'data'])->name('data.situs');
Route::get('/situs/{slug}', [PetaController::class, 'show'])->name('situs.show');
Route::get('/rute', [RuteController::class, 'index'])->name('rute.index');
Route::get('/rute/{slug}', [RuteController::class, 'show'])->name('rute.show');
Route::get('/paspor', [PetaController::class, 'paspor'])->name('paspor');
