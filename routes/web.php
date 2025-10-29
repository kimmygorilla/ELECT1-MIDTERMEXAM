<?php

use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('Welcome');
});

Route::get('/About', function () {
    return view('AboutMe');
});

Route::get('/Gallery', function () {
    return view('Gallery');
});
