<?php

use App\Http\Controllers\BeritaController;
use App\Http\Controllers\EkstrakurikulerController;
use App\Http\Controllers\GaleriController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('index');
});
Route::get('/berita', function () {
    return view('berita');
});
Route::get('/ekstrakurikuler', function () {
    return view('ekstrakurikuler');
});
// Route::resource('ekstrakurikuler', EkstrakurikulerController::class);

Route::get('/galeri', function () {
    return view('galeri');
});
Route::get('/profile', function () {
    return view('profile');
});
Route::get('/beritasatu', function () {
    return view('beritasatu');
});
Route::get('/beritadua', function () {
    return view('beritadua');
});
Route::get('/beritatiga', function () {
    return view('beritatiga');
});
Route::get('/pplg', function () {
    return view('pplg');
});
Route::get('/tjkt', function () {
    return view('tjkt');
});
Route::get('/tbsm', function () {
    return view('tbsm');
});
Route::get('/dkv', function () {
    return view('dkv');
});
Route::get('/toi', function () {
    return view('toi');
});

Route::get('/berita', [BeritaController::class, 'index'])->name('berita.index');
Route::get('/galeri', [GaleriController::class, 'index'])->name('galeri.index');
Route::get('/ekstrakurikuler', [EkstrakurikulerController::class, 'index'])->name('ekstrakurikuler.index');
//Route::get('/ekstrakurikuler', [EkstrakurikulerController::class, 'eskul'])->name('ekstrakurikuler');