<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Buku_Controller;
use App\Http\Controllers\Anggota_Controller;
use App\Http\Controllers\Peminjaman_Controller;

Route::get('/', function () {
    return view('welcome');
});

Route::resource('buku', Buku_Controller::class);
Route::resource('anggota', Anggota_Controller::class);
Route::resource('peminjaman', Peminjaman_Controller::class);