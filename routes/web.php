<?php

use Illuminate\Support\Facades\Route;

Route::get('/', fn() => view('home'));
Route::get('/produk', fn() => view('produk'));
Route::get('/about', fn() => view('about'));
Route::get('/kontak', fn() => view('kontak'));
