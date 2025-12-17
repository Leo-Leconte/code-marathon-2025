<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class UserController extends Controller
{
    public function show(User $user)
    {
        // 1. Chargement des relations
        // Note: Assure-toi que dans Article.php tu as bien une méthode 'caracteristiques()'
        $user->load(['likes.caracteristiques', 'suiveurs', 'suivis']);

        // 2. Gestion des BROUILLONS (Ticket Page Personnelle)
        $brouillons = collect();

        if (Auth::check() && Auth::id() === $user->id) {
            // Utilise 'est_actif' comme défini dans la migration
            $brouillons = $user->mesArticles()->where('est_actif', false)->get();
        }

        // 3. Calcul des préférences
        $articlesAimes = $user->likes;
        $preferences = collect();

        foreach ($articlesAimes as $article) {
            // Si l'article n'a pas de caractéristiques, ça évite le crash
            if($article->caracteristiques) {
                foreach ($article->caracteristiques as $caracteristique) {
                    $preferences->push($caracteristique);
                }
            }
        }
        $preferences = $preferences->unique('id');

        // 4. Stats
        $nbSuiveurs = $user->suiveurs->count();
        $nbSuivis = $user->suivis->count();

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

    // AJOUT DE LA MÉTHODE MANQUANTE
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