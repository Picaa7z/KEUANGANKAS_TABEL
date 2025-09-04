<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\SiswaController;
use App\Http\Controllers\KasController;
use App\Http\Controllers\BulanKasController;

Route::get('/', fn () => redirect()->route('siswas.index'));

Route::resource('siswas', SiswaController::class);
Route::resource('kas', KasController::class);
Route::resource('bulan-kas', BulanKasController::class);

