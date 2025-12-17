<?php

use App\Http\Controllers\ArticleController;
use App\Http\Controllers\LikeController;
use App\Models\Article;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\UserController;
use App\Http\Controllers\SearchController;

Route::get('/', [ArticleController::class, 'accueil'])
    ->name('accueil');

Route::get('/articles', [ArticleController::class, 'index'])->name("articles");

Route::get('/contact', function () {
    return view('statiques.contact'); // Enlève 'statiques.'
})->name("contact");
Route::post('/contact', function (Request $request) {
    return back()->with('success', 'Votre message a bien été envoyé ! 🚀');
});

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

// Routes Utilisateur
Route::get('/user/{user}', [UserController::class, 'show'])->name('user.show');

Route::post('/user/{user}/follow', [UserController::class, 'toggleFollow'])
    ->name('user.follow')
    ->middleware('auth');

// Route Article (Temporaire via Closure)
Route::get('/article/{article}', function (Article $article) {
    // Charger les commentaires et leur auteur pour éviter tout problème d'accès aux relations
    $article->load('avis.user');

    // Incrémenter le compteur de vues une seule fois par session pour cet article
    $viewed = session()->get('viewed_articles', []);
    if (!in_array($article->id, $viewed)) {
        $article->increment('nb_vues');
        // rafraîchir le modèle pour que la vue reçoive la valeur à jour
        $article->refresh();
        $viewed[] = $article->id;
        session()->put('viewed_articles', $viewed);
    }

    return view('articles.show', ['article' => $article]);
})->name('article.show');

// --- RECHERCHE ---
Route::get('/search', [SearchController::class, 'index'])->name('search');

// --- UTILISATEUR (Suite) ---
// Listes Abonnés / Abonnements
Route::get('/user/{user}/followers', [UserController::class, 'followers'])->name('user.followers');
Route::get('/user/{user}/followings', [UserController::class, 'followings'])->name('user.followings');

// Modification / Suppression (Protégées par auth)
Route::middleware('auth')->group(function () {
    Route::get('/user/{user}/edit', [UserController::class, 'edit'])->name('user.edit');
    Route::put('/user/{user}', [UserController::class, 'update'])->name('user.update');
    Route::delete('/user/{user}', [UserController::class, 'destroy'])->name('user.destroy');
});

Route::post('/article/{article}/like', [LikeController::class, 'toggle'])
    ->middleware('auth')
    ->name('article.like');