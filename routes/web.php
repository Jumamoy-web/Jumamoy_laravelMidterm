<?php

use Illuminate\Support\Facades\Route;


Route::get('/', function () {
    return view('pages.categories');
})->name('categories');


Route::get('/about', function () {
    return view('pages.authors');
})->name('authors');


Route::get('/student', function () {
    return view('pages.books');
})->name('books');
