<?php

use App\Http\Controllers\AuthController;
use App\Http\Controllers\ProductController;
use App\Http\Middleware\AuthMiddleware;
use Illuminate\Support\Facades\Route;

// Route::get('/product', function () {
//     return view('product');

Route::get('/login',[AuthController::class,'login'])->name('auth.login');
Route::get('/register',[AuthController::class,'register'])->name('auth.register');
Route::post('/login/process',[AuthController::class,'processLogin'])->name('auth.loginProcess');
Route::post('/register/process',[AuthController::class,'registerProcess'])->name('auth.registerProcess');
Route::get('/logout',[AuthController::class,'logout'])->name('auth.logout');

Route::middleware([AuthMiddleware::class])->group(function () {
    Route::get('/product',[ProductController::class,'index'])->name('product.index');
    Route::get('/product/create',[ProductController::class,'create']);
    Route::get('/product/edit/{id}',[ProductController::class,'edit'])->name('product.edit');
    Route::post('/product/update/{id}',[ProductController::class,'update'])->name('product.update');
    Route::get('/product/{id}',[ProductController::class,'delete'])->name('product.delete');
    Route::post('/product/delete-selected',[ProductController::class,'deleteSelected'])->name('product.delete.selected');
    Route::post('/product/store',[ProductController::class,'store'])->name('product.store');
});