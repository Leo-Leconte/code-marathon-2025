<?php

namespace App\Http\Controllers;

use App\Models\Article;
use Illuminate\Http\Request;

class ArticleController extends Controller
{
    public function accueil()
    {
        $articles = Article::with('user')
            ->where('en_ligne', true)
            ->latest()
            ->take(10)
            ->get();

        return view('statiques.accueil', [
            'articles' => $articles,
            'title' => 'Accueil'
        ]);
    }

    /**
     * Détail d’un article
     */
    public function show(Article $article)
    {
        return view('articles.show', [
            'article' => $article,
            'title' => $article->titre
        ]);
    }
}
