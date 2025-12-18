<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;

class UserController extends Controller
{
    // --- (Méthode show existante : ne change pas, je la résume ici) ---
    public function show(User $user)
    {
        // ... (Ton code existant pour show) ...
        // Je remets juste l'essentiel pour la structure
        $user->load(['likes.rythme', 'likes.accessibilite', 'suiveurs', 'suivis']);
        $brouillons = collect();
        if (Auth::check() && Auth::id() === $user->id) {
            $brouillons = $user->mesArticles()->where('en_ligne', false)->get();
        }
        $articlesAimes = $user->likes;
        $preferences = collect();
        foreach ($articlesAimes as $article) {
            if ($article->rythme) $preferences->push($article->rythme);
            if ($article->accessibilite) $preferences->push($article->accessibilite);
        }
        $preferences = $preferences->unique('id');
        $nbSuiveurs = $user->suiveurs->count();
        $nbSuivis = $user->suivis->count();
        $estDejaSuivi = Auth::check() ? $user->suiveurs->contains(Auth::id()) : false;

        // NOUVEAU : Récupérer les profils similaires
        $profilsSimilaires = collect();
        if ($articlesAimes->isNotEmpty()) {
            $articlesAimesIds = $articlesAimes->pluck('id')->toArray();

            // Récupérer les utilisateurs qui ont aimé les mêmes articles
            $profilsSimilaires = User::where('id', '!=', $user->id)
                ->whereHas('likes', function ($query) use ($articlesAimesIds) {
                    $query->whereIn('article_id', $articlesAimesIds);
                })
                ->with('likes')
                ->distinct()
                ->limit(6)
                ->get();
        }

        return view('user.show', compact('user', 'articlesAimes', 'preferences', 'nbSuiveurs', 'nbSuivis', 'estDejaSuivi', 'brouillons', 'profilsSimilaires'));
    }

    public function toggleFollow(User $user)
    {
        $currentUser = Auth::user();
        if (!$currentUser || $currentUser->id === $user->id) return back();
        $currentUser->suivis()->toggle($user->id);
        return back();
    }

    // --- NOUVELLES MÉTHODES ---
    public function redac()
    {
        $users = User::with(['mesArticles', 'suiveurs', 'suivis', 'likes'])
            ->withCount(['mesArticles', 'suiveurs', 'suivis', 'likes'])
            ->get();

        return view('user.redacteur', compact('users'));
    }

    // 1. Liste des abonnés
    public function followers(User $user)
    {
        $users = $user->suiveurs; // On récupère la liste
        $title = "Abonnés de " . $user->name;
        return view('user.list', compact('users', 'title'));
    }

    // 2. Liste des abonnements
    public function followings(User $user)
    {
        $users = $user->suivis;
        $title = "Abonnements de " . $user->name;
        return view('user.list', compact('users', 'title'));
    }

    // 3. Formulaire de modification
    public function edit(User $user)
    {
        // Sécurité : Seul le propriétaire peut modifier
        if (Auth::id() !== $user->id) {
            return redirect()->route('user.show', $user->id);
        }
        return view('user.edit', compact('user'));
    }

    // 4. Enregistrer les modifications
    public function update(Request $request, User $user)
    {
        if (Auth::id() !== $user->id) abort(403);

        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|unique:users,email,'.$user->id,
            // Optionnel : gestion du mot de passe
            'password' => 'nullable|min:8|confirmed',
        ]);

        $user->name = $validated['name'];
        $user->email = $validated['email'];

        if (!empty($validated['password'])) {
            $user->password = Hash::make($validated['password']);
        }

        $user->save();

        return redirect()->route('user.show', $user->id)->with('success', 'Profil mis à jour !');
    }

    // 5. Supprimer le compte
    public function destroy(User $user)
    {
        if (Auth::id() !== $user->id) abort(403);

        // On déconnecte l'utilisateur avant de supprimer
        Auth::logout();
        $user->delete();

        return redirect()->route('accueil')->with('success', 'Votre compte a été supprimé.');
    }
}
