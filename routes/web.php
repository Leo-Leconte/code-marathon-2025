<?php

use App\Http\Controllers\ArticleController;
use App\Models\User;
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

Route::get('/article', function () {
    return view('articles.show');
})->name("article");

// Modif pour créer les articles
Route::get('/article/create', [ArticleController::class, 'create'])->name('articles.create');
Route::post('/article/create', [ArticleController::class, 'store'])->name('articles.store');
