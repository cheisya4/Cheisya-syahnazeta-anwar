<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\ProductController;

Route::get('/', [ProductController::class, 'index']);
Route::get('/tambah', [ProductController::class, 'create']);
Route::post('/store', [ProductController::class, 'store']);