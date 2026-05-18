<?php

use App\Http\Controllers\AdminController;
use App\Http\Controllers\Auth\LogoutController;
use App\Http\Controllers\Auth\Register;
use App\Http\Controllers\BrandController;
use App\Http\Controllers\CategoryController;
use App\Http\Controllers\messageController;
use App\Http\Controllers\OrderController;
use App\Http\Controllers\ShopController;
use App\Http\Controllers\SneakerController;
use App\Http\Controllers\UserController;
use Illuminate\Support\Facades\Route;
use App\Http\Middleware\EnsureTokenIsValid;
use App\Models\User;

Route::get('/',[SneakerController::class,'SneakersHome']);
Route::get('/contact',[ShopController::class,'shops'] );
Route::post('/contact',[messageController::class,'sendMessage'] );
Route::get('/products',[SneakerController::class,'SneakersShop']);
Route::get('/login', function () {
    return view('layouts.login.index');
});
Route::get('/user',[UserController::class,'index']);
Route::post('/register', Register::class);
Route::view('/register','layouts.register.index')->name('register');

Route::view('/login','layouts.login.index')->name('login');
Route::post('/login', \App\Http\Controllers\Auth\LoginController::class);

Route::get('/product',[SneakerController::class,'SneakerProduct'] );

Route::get('/cart', function () {
    return view('layouts.cart.index');
})->middleware('auth');
Route::get('/user',[OrderController::class,'OrderView'])->middleware('auth');
Route::post('/cart',[OrderController::class,'Order']);
Route::post('/logout', LogoutController::class)->middleware('auth')->name('logout');
Route::get('/admin',[AdminController::class,'index'])->middleware('role:1')->name('admin');
Route::get('/author', function () {
    return view('layouts.author.index');
});

Route::post('/admin',[AdminController::class,'addToTable']);

Route::post('/orders',[AdminController::class,'addToTable']);
Route::put('/admin',[AdminController::class,'UpdateColumn']);
Route::delete('/admin',[AdminController::class,'DeleteRow']);

Route::get('/brands',[BrandController::class,'index']);
Route::get('/category',[CategoryController::class,'index']);