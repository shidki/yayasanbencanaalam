<?php

use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('main');
});


Route::get('/tentang', function () {
    return view('info.tentangkami');
});
Route::get('/visimisi', function () {
    return view('info.visimisi');
});
Route::get('/struktur', function () {
    return view('info.struktur');
});
Route::get('/kebijakan', function () {
    return view('info.kebijakan');
});
Route::get('/distribusi', function () {
    return view('program.distribusi');
});
Route::get('/pemulihan/infra', function () {
    return view('program.pemulihan_infra');
});
Route::get('/bantuanHunian', function () {
    return view('program.bantuanHunian');
});
Route::get('/pendampinganPsikososial', function () {
    return view('program.pendampinganPsikososial');
});
Route::get('/dapurUmum', function () {
    return view('program.dapurUmum');
});
Route::get('/galeri', function () {
    return view('galeri');
});
Route::get('/kontak', function () {
    return view('kontak');
});
