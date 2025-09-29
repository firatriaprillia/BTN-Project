<?php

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
