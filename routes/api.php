<?php

use Illuminate\Support\Facades\Route;
use App\Models\Siswa;
use App\Models\Kas;

Route::get('/siswas', fn() => Siswa::orderBy('nama')->paginate(20));
Route::get('/kas', function () {
    return Kas::with('siswa')->orderByDesc('tanggal')->paginate(20);
});
