<?php

use App\Http\Controllers\ProductsController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
});

Route::get('/products',[ProductsController::class,'index'])->name('index');
Route::get('/products/create',[ProductsController::class,'create'])->name('create');
Route::post('/products',[ProductsController::class,'store'])->name('store');
Route::get('/products/{product}/edit',[ProductsController::class,'edit'])->name('edit');
Route::put('/products/{product}/update',[ProductsController::class,'update'])->name('update');
Route::delete('/products/{product}/deletekor',[ProductsController::class,'deletekor'])->name('deletekor');
