<?php

use App\Model\Brand;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Route;
use Symfony\Component\Console\Input\Input;

Route::get('/home', 'HomeController@index')->name('home');
Route::match(['get','post'], '/cart','Front\CartController@Cart')->name('Cart');
Route::match(['get','post'],'/checkout','Front\CheckoutController@index')->name('checkout');
Route::get('/','Front\HomeController@index')->name('Home');

