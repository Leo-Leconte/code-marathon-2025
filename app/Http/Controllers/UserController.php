<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class UserController extends Controller
{
    /**
     * Affiche le profil d'un utilisateur (Ticket 9)
     */
    public function show(User $user)
    {
        // 1. Eager Loading : On charge les relations pour éviter de faire 50 requêtes SQL
        // Note: Assure-toi que dans ton modèle Article, la relation s'appelle bien 'caracteristiques'
        $user->load(['likes.caracteristiques', 'suiveurs', 'suivis']);

        // 2. Récupérer les articles aimés (demandé dans le ticket)
        $articlesAimes = $user->likes;

        // 3. Calculer les préférences (Rythmes et ambiances)
        // On parcourt les articles aimés et on récupère leurs caractéristiques
        $preferences = collect();
        foreach ($articlesAimes as $article) {
            foreach ($article->caracteristiques as $caracteristique) {
                $preferences->push($caracteristique);
            }
        }
        // On enlève les doublons (pour ne pas afficher 10 fois "Rock")
        $preferences = $preferences->unique('id');

        // 4. Compteurs pour les stats
        $nbSuiveurs = $user->suiveurs->count();
        $nbSuivis = $user->suivis->count();

        // 5. Gestion du bouton "Suivre"
        $estDejaSuivi = false;
        if (Auth::check()) {
            // Est-ce que MOI (connecté) je suis dans la liste des suiveurs de cet utilisateur ?
            $estDejaSuivi = $user->suiveurs->contains(Auth::id());
        }

        return view('user.show', compact(
            'user',
            'articlesAimes',
            'preferences',
            'nbSuiveurs',
            'nbSuivis',
            'estDejaSuivi'
        ));
    }

    /**
     * Permet de suivre ou ne plus suivre un utilisateur
     */
    public function toggleFollow(User $user)
    {
        $currentUser = Auth::user();

        // Sécurité : on ne peut pas se suivre soi-même
        if ($currentUser->id === $user->id) {
            return back()->with('error', 'Vous ne pouvez pas vous suivre vous-même.');
        }

        // La méthode toggle() : 
        // - Si la relation existe, elle l'enlève (Unfollow)
        // - Si elle n'existe pas, elle la crée (Follow)
        $currentUser->suivis()->toggle($user->id);

        return back(); // On recharge la page précédente
    }
}