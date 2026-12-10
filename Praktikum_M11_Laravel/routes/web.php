<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\ProductController;

Route::get('/', function () {
    return view('welcome');
});

Route::resource('products', ProductController::class);
Route::get('methode-baru', [ProductController::class, 'methodeBaru'])->name('methode.baru');


use App\Http\Controllers\BiodataController;

Route::get('/biodata', [BiodataController::class, 'index'])
    ->name('biodata.index');

Route::post('/biodata/simpan', [BiodataController::class, 'simpan'])
    ->name('biodata.simpan');

Route::get('/biodata/hasil', [BiodataController::class, 'hasil'])
    ->name('biodata.hasil');

