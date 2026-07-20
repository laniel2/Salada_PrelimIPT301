<?php

use Illuminate\Support\Facades\Route;

Route::get('/home', function () {
    return view('home');
})->name('home');


Route::get('/movies', function () {
    return view('pages.movies');
})->name('movies');


Route::get('/genres', function () {
    return view('pages.genres');
})->name('genres');



Route::get('/reviews', function () {
    return view('pages.reviews');
})->name('reviews');
