<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\UserController;
use App\Http\Controllers\SettingController;

Route::get('/', [SettingController::class, 'home'])->name('home');

Route::group([
    'prefix'=>'user',
    'as'=>'user.',
    'controller'=>UserController::class
], function(){
    Route::get('/signup', 'signup')->name('signup');
    Route::get('/login', 'login')->name('login');
    Route::post('/store', 'store')->name('store');
    Route::post('/loginToAccount', 'loginToAccount')->name('loginToAccount');
});