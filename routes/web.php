<?php

use Illuminate\Support\Facades\Route;
use App\Models\User;
use App\Models\Article; // <--- AJOUT IMPORTANT
use App\Http\Controllers\UserController; // <--- AJOUT IMPORTANT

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