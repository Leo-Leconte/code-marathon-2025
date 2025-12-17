<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class UserController extends Controller
{
    public function show(User $user)
    {
        // 1. CHARGEMENT DES RELATIONS
        // On charge 'rythme' et 'accessibilite' car 'caracteristiques' n'existe pas
        $user->load(['likes.rythme', 'likes.accessibilite', 'suiveurs', 'suivis']);

        // 2. GESTION DES BROUILLONS (Visible uniquement si c'est mon profil)
        $brouillons = collect();
        if (Auth::check() && Auth::id() === $user->id) {
            // On récupère les articles où 'est_actif' est faux
            // Note : Assure-toi que la relation 'mesArticles' existe dans User.php
            $brouillons = $user->mesArticles()->where('est_actif', false)->get();
        }

        // 3. CALCUL DES PRÉFÉRENCES (Rythmes + Accessibilités)
        $articlesAimes = $user->likes;
        $preferences = collect();

        foreach ($articlesAimes as $article) {
            // Si l'article a un rythme, on l'ajoute
            if ($article->rythme) {
                $preferences->push($article->rythme);
            }
            // Si l'article a une accessibilité, on l'ajoute
            if ($article->accessibilite) {
                $preferences->push($article->accessibilite);
            }
        }

        // On enlève les doublons (ex: éviter d'avoir 2 fois "Rock")
        $preferences = $preferences->unique('id');

        // 4. STATISTIQUES
        $nbSuiveurs = $user->suiveurs->count();
        $nbSuivis = $user->suivis->count();

        // 5. GESTION DU BOUTON SUIVRE
        $estDejaSuivi = false;
        if (Auth::check()) {
            $estDejaSuivi = $user->suiveurs->contains(Auth::id());
        }

        return view('user.show', compact(
            'user',
            'articlesAimes',
            'preferences',
            'nbSuiveurs',
            'nbSuivis',
            'estDejaSuivi',
            'brouillons'
        ));
    }

    public function toggleFollow(User $user)
    {
        $currentUser = Auth::user();

        if ($currentUser->id === $user->id) {
            return back();
        }

        $currentUser->suivis()->toggle($user->id);

        return back();
    }
}