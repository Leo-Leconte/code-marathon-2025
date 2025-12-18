<?php
namespace App\Http\Controllers;

use App\Models\Article;
use App\Models\Avis;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class AvisController extends Controller
{
    public function store(Request $request, Article $article)
    {
        $request->validate([
            'contenu' => 'required|string|min:3|max:2000',
        ]);

        Avis::create([
            'contenu' => $request->contenu,
            'article_id' => $article->id,
            'user_id' => Auth::id(),
        ]);

        return redirect()
            ->route('article.show', $article)
            ->with('success', 'Commentaire ajouté');
    }
}

