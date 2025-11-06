<?php

use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('home', ['title'=>'HOME']);
});

Route::get('/blogs', function () {
    return view('blogs', ['title'=>'BLOGS']);
});

Route::get('/about', function () {
    return view('about', ['title'=>'ABOUT']);
});

Route::get('/contact', function () {
    return view('contact', ['title'=>'CONTACT']);
});
