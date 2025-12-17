<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\User;
use App\Models\Article;

class SearchController extends Controller
{
    public function index(Request $request)
    {
        $query = $request->input('q');

        if (!$query) {
            return redirect()->route('accueil');
        }

        // 1. Recherche des Utilisateurs (Par nom)
        $users = User::where('name', 'LIKE', "%{$query}%")->get();

        // 2. Recherche des Articles
        $articles = Article::where('est_actif', true)
            ->where(function($q) use ($query) {
                $q->where('titre', 'LIKE', "%{$query}%")
                    ->orWhere('resume', 'LIKE', "%{$query}%")
                    ->orWhere('texte', 'LIKE', "%{$query}%");
            })
            ->get();

        return view('search.results', compact('users', 'articles', 'query'));
    }
}