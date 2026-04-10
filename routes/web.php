<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\UsersController;
use App\Http\Controllers\ProductsController;

// route::get('/', function () {
//      return view('welcome');
// });

Route::get('/users', [UsersController::class, 'index'])->name('users.index');
Route::post('/users', [UsersController::class, 'store']);

Route::get('/inscription', [UsersController::class, 'showInscription'])->name('users.inscription');
Route::post('/inscription', [UsersController::class, 'storeInscription']);

Route::get('/products', [ProductsController::class, 'index'])->name('products.index');
Route::post('/products', [ProductsController::class, 'store'])->name('products.store');
Route::get('/products/create', [ProductsController::class, 'showCreate'])->name('products.create');
Route::get('/products/{id}/edit', [ProductsController::class, 'showUpdate'])->name('products.edit');
Route::put('/products/{id}', [ProductsController::class, 'update'])->name('products.update');
Route::delete('/products/{id}', [ProductsController::class, 'delete'])->name('products.delete');
