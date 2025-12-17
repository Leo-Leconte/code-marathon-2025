<?php

use App\Models\User;
use App\Models\Article;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\UserController;


Route::get('/', function () {
    $articles = Article::where('est_actif', true)->latest()->get();
    return view('statiques.accueil', compact('articles'));
})->name("accueil");

Route::get('/contact', function () {
    return view('statiques.contact');
})->name("contact");

Route::get('/test-vite', function () {
    return view('statiques.test-vite');
})->name("test-vite");

Route::get('/home', function () {
    return view('statiques.home');
})->name("home");

// Routes Utilisateur
Route::get('/user/{user}', [UserController::class, 'show'])->name('user.show');

Route::post('/user/{user}/follow', [UserController::class, 'toggleFollow'])
    ->name('user.follow')
    ->middleware('auth');

// Route Article (Temporaire via Closure)
Route::get('/article/{article}', function (Article $article) {
    // Assure-toi que la vue 'articles.show' existe
    return view('articles.show', ['article' => $article]);
})->name('article.show');
