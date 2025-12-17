<?php

use App\Http\Controllers\ArticleController;
use App\Models\Article;
use Illuminate\Support\Facades\Route;

Route::get('/', [ArticleController::class, 'accueil'])
    ->name('accueil');

Route::get('/articles', [ArticleController::class, 'index'])->name("articles");

Route::get('/contact', function () {
    return view('statiques.contact');
})->name("contact");

Route::get('/test-vite', function () {
    return view('statiques.test-vite');
})->name("test-vite");

Route::get('/home', function () {
    return view('statiques.home');
})->name("home");

Route::get('/article/{article}', function (Article $article) {
    return view('articles.show', ['article' => $article]);
})->name('article.show');
