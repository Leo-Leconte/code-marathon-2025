<?php

use App\Models\User;
use App\Models\Article;
use Illuminate\Support\Facades\Route;


Route::get('/', function () {
    return view('welcome');
})->name("accueil");

Route::get('/contact', function () {
    return view('contact');
})->name("contact");

Route::get('/test-vite', function () {
    return view('test-vite');
})->name("test-vite");

Route::get('/home', function () {
    return view('home');
})->name("home");

Route::get('/article/{article}', function (Article $article) {
    return view('articles.show', ['article' => $article]);
})->name('article.show');
