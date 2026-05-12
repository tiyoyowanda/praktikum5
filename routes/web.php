<?php

use Illuminate\Support\Facades\Route;



// 3 route mengembalikan string biasa

Route::get('/hello', function () {
    return "Hello World";
});

Route::get('/about', function () {
    return "Ini adalah halaman About";
});

Route::get('/contact', function () {
    return "Ini adalah halaman Contact";
});


// 2 route dengan parameter

Route::get('/user/{name}', function ($name) {
    return "Halo, $name";
});

Route::get('/mahasiswa/{nama}/{nim}', function ($nama, $nim) {
    return "Nama: $nama, NIM: $nim";
});