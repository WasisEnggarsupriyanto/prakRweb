<?php

use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
});

Route::get('/about',function (){
return "ini adalah halaman about";
});
Route::get('/', function () {
    return "Welcome to Mobile Legends ";
});

Route::get('/profile', function () {
    return "selamat datang di Halaman Profile";
});

Route::get('/services', function () {
    return "selamat datang di Halaman Services";
});

//ini yang parameter
Route::get('/mahasiswa/{nama}', function ($nama) {
    return "Nama Mahasiswa: " . $nama;
});
Route::get('/nilai/{matkul}/{nilai}', function ($matkul, $nilai) {
    return "Mata Kuliah: " . $matkul . 
    " | Nilai: " . $nilai;
});