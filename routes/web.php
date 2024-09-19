<?php

use App\Model\Brand;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Route;
use Symfony\Component\Console\Input\Input;

Route::get('/home', 'HomeController@index')->name('home');
