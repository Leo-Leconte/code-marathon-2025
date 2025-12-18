<?php

namespace App\Http\Controllers;

use App\Models\Accessibilite;
use App\Models\Article;
use App\Models\Conclusion;
use App\Models\Rythme;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;

class ArticleController extends Controller
{
    public function accueil()
    {
        $articles = Article::with('editeur')
            ->where('en_ligne', true)
            ->latest()
            ->take(6)
            ->get();

        return view('statiques.accueil', [
            'articles' => $articles
        ]);
    }

    public function index(Request $request)
    {
        // 1. Début de la requête
        $query = Article::query();
        // (Ajoutez ->with('...') si besoin pour optimiser)

        // 2. Filtres (basés sur les noms de vos select dans la vue)
        if ($request->filled('rythme_id')) {
            $query->where('rythme_id', $request->get('rythme_id'));
        }
        if ($request->filled('accessibilite_id')) {
            $query->where('accessibilite_id', $request->get('accessibilite_id'));
        }
        if ($request->filled('conclusion_id')) {
            $query->where('conclusion_id', $request->get('conclusion_id'));
        }

        // 3. Gestion du TRI (Ajouté ici)
        if ($request->get('sort') === 'alpha_asc') {
            $query->orderBy('titre', 'asc');
        }
        elseif ($request->get('sort') === 'alpha_desc') {
            $query->orderBy('titre', 'desc');
        }
        else {
            // Par défaut
            $query->latest();
        }

        // 4. Récupération des données
        $articles = $query->paginate(10); // ou ->get()

        // 5. Retour vers la vue avec toutes les options
        return view('articles.index', [
            'articles' => $articles,
            'rythmes' => Rythme::all(),
            'accessibilites' => Accessibilite::all(),
            'conclusions' => Conclusion::all()
        ]);
    }

    public function create()
    {
        return view('articles.create')
            ->with('rythmes', Rythme::all())
            ->with('accessibilites', Accessibilite::all())
            ->with('conclusions', Conclusion::all());
    }


    public function store(Request $request)
    {
        $validatedData = $request->validate([
            'titre' => 'required|string|max:255',
            'resume' => 'required|string',
            'texte' => 'required|string',
            'image' => 'required|image|max:2048',
            'media' => 'required|file|max:15000',
            'rythme_id' => 'required|exists:rythmes,id',
            'accessibilite_id' => 'required|exists:accessibilites,id',
            'conclusion_id' => 'required|exists:conclusions,id',
        ]);

        $imagePath = $request->file('image')->store('articles/images', 'public');
        $mediaPath = $request->file('media')->store('articles/sons', 'public');

        Article::create([
            'titre' => $validatedData['titre'],
            'resume' => $validatedData['resume'],
            'texte' => $validatedData['texte'],
            'image' => $imagePath,
            'media' => $mediaPath,
            'rythme_id' => $validatedData['rythme_id'],
            'accessibilite_id' => $validatedData['accessibilite_id'],
            'conclusion_id' => $validatedData['conclusion_id'],
            'user_id' => Auth::id(),
            'en_ligne' => $request->has('en_ligne'),
            'nb_vues' => 0,
        ]);

        return redirect()->route('accueil')->with('status', "L'article a bien été enregistré !");
    }

    public function edit(Article $article)
    {
        return view('articles.edit', [
            'article' => $article,
            'rythmes' => Rythme::all(),
            'accessibilites' => Accessibilite::all(),
            'conclusions' => Conclusion::all()
        ]);
    }

    public function update(Request $request, Article $article)
    {
        $validatedData = $request->validate([
            'titre' => 'required|string|max:255',
            'resume' => 'required|string',
            'texte' => 'required|string',
            'image' => 'nullable|image|mimes:jpeg,png,jpg|max:2048',
            'media' => 'nullable|file|max:15000',
            'rythme_id' => 'required|exists:rythmes,id',
            'accessibilite_id' => 'required|exists:accessibilites,id',
            'conclusion_id' => 'required|exists:conclusions,id',
        ]);

        if ($request->hasFile('image')) {
            if($article->image) { Storage::disk('public')->delete($article->image); }
            $validatedData['image'] = $request->file('image')->store('articles/images', 'public');
        }

        if ($request->hasFile('media')) {
            if($article->media) { Storage::disk('public')->delete($article->media); }
            $validatedData['media'] = $request->file('media')->store('articles/sons', 'public');
        }

        $article->update(array_merge($validatedData, [
            'en_ligne' => $request->has('en_ligne')
        ]));

        return redirect()->route('accueil')->with('status', 'Article mis à jour !');
    }

    public function destroy(Article $article)
    {
        if($article->image) { Storage::disk('public')->delete($article->image); }
        if($article->media) { Storage::disk('public')->delete($article->media); }

        $article->delete();

        return redirect()->route('accueil')->with('status', 'Article supprimé !');
    }

    public function show(Article $article)
    {
        // Charger commentaires + auteurs
        $article->load('avis.user');

        // Comptage des vues (1 par session)
        $viewed = session()->get('viewed_articles', []);
        if (!in_array($article->id, $viewed)) {
            $article->increment('nb_vues');
            $article->refresh();
            session()->push('viewed_articles', $article->id);
        }

        // 🔥 Articles en rapport
        $articlesSimilaires = Article::where('id', '!=', $article->id)
            ->where('en_ligne', true)
            ->where(function ($query) use ($article) {
                $query->where('rythme_id', $article->rythme_id)
                    ->orWhere('accessibilite_id', $article->accessibilite_id)
                    ->orWhere('conclusion_id', $article->conclusion_id);
            })
            ->latest()
            ->take(4)
            ->get();

        return view('articles.show', compact('article', 'articlesSimilaires'));
    }


}