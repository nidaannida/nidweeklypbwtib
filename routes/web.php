<?php

use App\Http\Controllers\BeritaController;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\MahasiswaController;

Route::get('/', function () {
    return view('home', [
        "title" => "home"
    ]);
});

Route::get('/profile', function () {
    return view('profile', [
        "title" => "profile",
        "name" => "Annida",
        "nim" => "13242520044",
        "prodi" => "Teknologi Informasi",
        "gambar" => "images"
    ]);
});

Route::get('/contact', function () {
    return view('contact', [
        "title" => "contact"
    ]);
});

Route::get('/berita',[BeritaController::class,'tampilBerita']);

Route::get('/berita/{slug}', [BeritaController::class, 'getBerita']);

Route::get('/mahasiswa', [MahasiswaController::class, 'index']);