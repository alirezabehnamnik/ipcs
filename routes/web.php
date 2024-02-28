<?php

use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
|
| Here is where you can register web routes for your application. These
| routes are loaded by the RouteServiceProvider and all of them will
| be assigned to the "web" middleware group. Make something great!
|
*/


Auth::routes();

Route::get('/', [App\Http\Controllers\HomeController::class, 'index'])->name('home');
Route::get('/cat/{prefix}', [App\Http\Controllers\HomeController::class, 'showCat'])->name('showCat');
Route::get('/prod/{id}', [App\Http\Controllers\HomeController::class, 'showProd'])->name('showProd');
Route::get('/gal/{id}', [App\Http\Controllers\HomeController::class, 'showGal'])->name('showGal');
// Route::get('/', [App\Http\Controllers\HomeController::class, 'index'])->name('home');
