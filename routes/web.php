<?php

use App\Http\Controllers\Auth\Register;
use App\Http\Controllers\OrderController;
use App\Http\Controllers\ShopController;
use App\Http\Controllers\SneakerController;
use App\Http\Controllers\UserController;
use Illuminate\Support\Facades\Route;
use App\Http\Middleware\EnsureTokenIsValid;
use App\Models\User;

Route::get('/',[SneakerController::class,'SneakersHome']);
Route::get('/contact',[ShopController::class,'shops'] );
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
});
Route::get('/user',[OrderController::class,'OrderView']);
Route::post('/cart',[OrderController::class,'Order']);