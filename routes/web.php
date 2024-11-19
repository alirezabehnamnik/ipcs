<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Auth\LoginController;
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


Route::get('login', [LoginController::class, 'showLoginForm'])->name('login');
Route::post('login', [LoginController::class, 'login']);
Route::post('logout', [LoginController::class, 'logout'])->name('logout');

Route::get('/', [App\Http\Controllers\HomeController::class, 'index'])->name('home');
Route::get('/shop', [App\Http\Controllers\HomeController::class, 'shop'])->name('shop');
Route::get('/shop/search', [App\Http\Controllers\HomeController::class, 'search'])->name('search');
Route::get('/reysa', [App\Http\Controllers\HomeController::class, 'reysa'])->name('reysa');
Route::get('/cat/{prefix}', [App\Http\Controllers\HomeController::class, 'showCat'])->name('showCat');
Route::get('/prod/{id}', [App\Http\Controllers\HomeController::class, 'showProd'])->name('showProd');
Route::get('/gal/{id}', [App\Http\Controllers\HomeController::class, 'showGal'])->name('showGal');

Route::redirect('/admin', '/admin/product');
Route::prefix('admin')->middleware('auth')->controller(App\Http\Controllers\AdminController::class)->name('admin.')->group(function () {
    Route::prefix('category')->name('category.')->group(function () {
        Route::get('/', 'categoryShow')->name('index');
        Route::get('/add', 'categoryAdd')->name('add');
        Route::post('/addSave', 'categoryAddSave')->name('add.save');
        Route::get('/edit/{id}', 'categoryEdit')->name('edit');
        Route::post('/editSave/{id}', 'categoryEditSave')->name('edit.save');
        Route::get('/delete/{id}', 'categoryDelete')->name('delete');
    });
    Route::prefix('product')->name('product.')->group(function () {
        Route::get('/', 'productShow')->name('index');
        Route::get('/stock/{id}', 'productStock')->name('stock');
        Route::get('/slider/{id}', 'productSlider')->name('slider');
        Route::get('/top/{id}', 'productTop')->name('top');
        Route::get('/add', 'productAdd')->name('add');
        Route::post('/addSave', 'productAddSave')->name('add.save');
        Route::get('/edit/{id}', 'productEdit')->name('edit');
        Route::post('/editSave/{id}', 'productEditSave')->name('edit.save');
        Route::get('/delete/{id}', 'productDelete')->name('delete');
    });
    Route::prefix('brand')->name('brand.')->group(function () {
        Route::get('/', 'brandShow')->name('index');
        Route::get('/add', 'brandAdd')->name('add');
        Route::post('/addSave', 'brandAddSave')->name('add.save');
        Route::get('/edit/{id}', 'brandEdit')->name('edit');
        Route::post('/editSave/{id}', 'brandEditSave')->name('edit.save');
        Route::get('/delete/{id}', 'brandDelete')->name('delete');
    });
    Route::prefix('gallery')->name('gallery.')->group(function () {
        Route::get('/', 'galleryShow')->name('index');
        Route::get('/add', 'galleryAdd')->name('add');
        Route::post('/addSave', 'galleryAddSave')->name('add.save');
        Route::get('/edit/{id}', 'galleryEdit')->name('edit');
        Route::post('/editSave/{id}', 'galleryEditSave')->name('edit.save');
        Route::get('/delete/{id}', 'galleryDelete')->name('delete');
    });
    Route::prefix('variable')->name('variable.')->group(function () {
        Route::get('/', 'variableShow')->name('index');
        Route::get('/add', 'variableAdd')->name('add');
        Route::post('/addSave', 'variableAddSave')->name('add.save');
        Route::get('/edit/{id}', 'variableEdit')->name('edit');
        Route::post('/editSave/{id}', 'variableEditSave')->name('edit.save');
        Route::get('/delete/{id}', 'variableDelete')->name('delete');
    });
});
