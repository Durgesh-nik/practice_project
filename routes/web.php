<?php

use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
});


Route::get('/{any}', function () {
    return view('welcome'); // your Vue root blade file
    })->where('any', '.*');
