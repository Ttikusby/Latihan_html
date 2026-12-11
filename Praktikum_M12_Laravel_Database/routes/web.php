<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\PegawaiController;

Route::get('/', [PegawaiController::class, 'index']);

Route::get('/pegawai/tambah', [PegawaiController::class, 'createView']);

Route::post('/pegawai/simpan', [PegawaiController::class, 'create']);