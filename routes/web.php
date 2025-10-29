<?php

use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('main');
});

Route::get('/about', function () {
    return view('page.about');
})->name('about');

Route::get('/services', function () {
    return view('page.service');
})->name('services');

Route::get('/portfolio', function () {
    return view('page.portofolio');
})->name('portofolio');

Route::get('/portfolio/1', fn() => view('page.portfolio-detail1'));
Route::get('/portfolio/2', fn() => view('page.portfolio-detail2'));
Route::get('/portfolio/3', fn() => view('page.portfolio-detail3'));
Route::get('/portfolio/4', fn() => view('page.portfolio-detail4'));
Route::get('/portfolio/5', fn() => view('page.portfolio-detail5'));
Route::get('/portfolio/6', fn() => view('page.portfolio-detail6'));
Route::get('/portfolio/7', fn() => view('page.portfolio-detail7'));
Route::get('/portfolio/8', fn() => view('page.portfolio-detail8'));
Route::get('/portfolio/9', fn() => view('page.portfolio-detail9'));

Route::get('/contact', function () {
    return view('page.contact');
});
