<?php

use App\Http\Controllers\ArticleController;
use App\Models\User;
use App\Models\Article;
use Illuminate\Support\Facades\Route;

Route::get('/', [ArticleController::class, 'accueil'])
    ->name('accueil');

Route::get('/contact', function () {
    return view('statiques.contact');
})->name("contact");

Route::get('/test-vite', function () {
    return view('statiques.test-vite');
})->name("test-vite");

Route::get('/home', function () {
    return view('statiques.home');
})->name("home");


// Modif pour créer les articles
Route::get('/article/create', [ArticleController::class, 'create'])->name('articles.create');
Route::post('/article/create', [ArticleController::class, 'store'])->name('articles.store');

// Modif pour modifier les articles
Route::get('/article/{article}/edit', [ArticleController::class, 'edit'])->name('articles.edit');
Route::put('/article/{article}', [ArticleController::class, 'update'])->name('articles.update');
Route::delete('/article/{article}', [ArticleController::class, 'destroy'])->name('articles.destroy');

Route::get('/article/{article}', function (Article $article) {
    return view('articles.show', ['article' => $article]);
})->name('article.show');
