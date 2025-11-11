<?php

use App\Models\Blog;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('home', ['title'=>'HOME']);
});

Route::get('/blogs', function () {
    return view('blogs', ['title'=>'BLOGS', 'articles' => Blog::get()]);
});

Route::get('/blog/{id}', function($id){
    return view('blog', ['title'=>'Blog', 'article'=>Blog::find($id)]);
});

Route::get('/blogs/{slug}', function(){
    return view('blogs');
});

Route::get('/create-blog', function () {
    return view('create-blog', ['title'=>'Tambah Artikel']);
});

Route::get('/about', function () {
    return view('about', ['title'=>'ABOUT']);
});

Route::get('/contact', function () {
    return view('contact', ['title'=>'CONTACT']);
});

