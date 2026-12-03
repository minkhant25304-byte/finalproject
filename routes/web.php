<?php

use App\Http\Controllers\IndexController;
use Illuminate\Support\Facades\Route;

// Route::get('/', function () {
//     return view('welcome');
// });
Route::get('/' , [IndexController::class , 'homepage'])->name('homepage');
Route::get('/product/', [IndexController::class , 'productpage'])->name('productpage');