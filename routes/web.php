<?php

use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
});

Route::get('/kontrol-ulang', fn() => view('kontrol-ulang.index'));
Route::get('/kontrol-ulang/create', fn() => view('kontrol-ulang.create'));
Route::get('/kontrol-ulang/edit', fn() => view('kontrol-ulang.edit'));
Route::get('/kontrol-ulang/cek', fn() => view('kontrol-ulang.cek'))->name('kontrol.cek');
Route::get('/kontrol-ulang/hasil', fn() => view('kontrol-ulang.hasil'));
Route::get('/kontrol-ulang/approval', fn() => view('kontrol-ulang.approval'));