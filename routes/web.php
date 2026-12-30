<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\UserController;
use App\Http\Controllers\SettingController;

Route::get('/', [SettingController::class, 'home'])->name('home');
Route::get('/login', [UserController::class, 'login'])->name('login');
Route::get('/signup', [UserController::class, 'signup'])->name('signup');
Route::get('/logout', [UserController::class, 'logout'])->name('logout');
Route::view('/dashboard', 'admin.app.dashboard')->name('dashboard');
Route::group([
    'prefix'=>'user',
    'as'=>'user.',
    'controller'=>UserController::class
], function(){
    Route::post('/store', 'store')->name('store');
    Route::post('/loginToAccount', 'loginToAccount')->name('loginToAccount');
});