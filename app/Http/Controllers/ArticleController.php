<?php

namespace App\Http\Controllers;

use App\Models\Accessibilite;
use App\Models\Article;
use App\Models\Conclusion;
use App\Models\Rythme;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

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

    public function index()
    {
        $articles = Article::with('editeur')
            ->where('en_ligne', true)
            ->latest()
            ->get();

        return view('articles.index', [
            'articles' => $articles
        ]);
    }

    public function create(){

        $rythmes = Rythme::all();
        $accessibilites = Accessibilite::all();
        $conclusions = Conclusion::all();

        return view('articles.create', [
            'rythmes' => $rythmes,
            'accessibilites' => $accessibilites,
            'conclusions' => $conclusions
        ]);
    }

    public function store(Request $request){
        $validatedData = $request->validate([
            // La validation
            'titre' => 'required|string|max:255',
            'resume' => 'required|string',
            'texte' => 'required|string',
            'image' => 'required|image|mimes:jpeg,png,jpg', // Je suppose qu'on va utiliser uniquement ces extensions
            'media' => 'required|mimes:mp3,wav,ogg|max:15000', // Pareil ici donc
            // Pour vérifier que les id existent dans les bonnes tables
            'rythme_id' => 'required|exists:rythmes,id',
            'accessibilite_id' => 'required|exists:accessibilites,id',
            'conclusion_id' => 'required|exists:conclusions,id',
        ]);

        // La gestion des fichiers (qui sera enregistré dans storage donc)
        $imagePath = $request->file('image')->store('articles/images', 'public');
        $mediaPath = $request->file('media')->store('articles/sons', 'public');

        // L'insertion dans la db
        Article::create([
            'titre' => $validatedData['titre'],
            'resume' => $validatedData['resume'],
            'texte' => $validatedData['texte'],
            'image' => $imagePath, // Stockage du chemin de l'image
            'media' => $mediaPath, // Stockage du chemin du son
            'rythme_id' => $validatedData['rythme_id'],
            'accessibilite_id' => $validatedData['accessibilite_id'],
            'conclusion_id' => $validatedData['conclusion_id'],
            'user_id' => Auth::id(), // L'id du user connecté (celui qui crée l'article)
            'en_ligne' => $request->has('en_ligne'), // Case à cocher pour l'activation (true ou false du coup)
            'nb_vues' => 0, // Je la mets par défaut à 0
        ]);

        // Et une redirection pour terminer, je rajouterai plus tard si j'ai oublié quelque chose, aucun soucis à ce niveau-là
        return redirect()->route('accueil')->with("L'article a bien été enregistré !!");
    }
    public function edit(Article $article)
    {
        $rythmes = Rythme::all();
        $accessibilites = Accessibilite::all();
        $conclusions = Conclusion::all();

        return view('articles.edit', [
            'article' => $article,
            'rythmes' => $rythmes,
            'accessibilites' => $accessibilites,
            'conclusions' => $conclusions
        ]);
    }
    public function update(Request $request, Article $article)
    {
        $validatedData = $request->validate([
            'titre' => 'required|string|max:255',
            'resume' => 'required|string',
            'texte' => 'required|string',
            'image' => 'image|mimes:jpeg,png,jpg',
            'media' => 'mimes:mp3,wav,ogg|max:15000',
            'rythme_id' => 'required|exists:rythmes,id',
            'accessibilite_id' => 'required|exists:accessibilites,id',
            'conclusion_id' => 'required|exists:conclusions,id',
        ]);

        if ($request->hasFile('image')) {
            $validatedData['image'] = $request->file('image')->store('articles/images', 'public');
        }

        if ($request->hasFile('media')) {
            $validatedData['media'] = $request->file('media')->store('articles/sons', 'public');
        }

        $article->update(array_merge($validatedData, [
            'en_ligne' => $request->has('en_ligne')
        ]));

        return redirect()->route('accueil')->with('success', 'Article mis à jour !');
    }
    public function destroy(Article $article)
    {
        $article->delete();
        return redirect()->route('accueil')->with('status', 'Article supprimé !');
    }
}
