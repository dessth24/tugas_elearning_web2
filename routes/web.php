<?php

use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('landing', [
        'namaKlinik' => 'Klinik Medika Utama',
        'slogan' => 'Solusi Kesehatan Modern untuk Keluarga Anda'
    ]);
});
