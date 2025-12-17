<?php
namespace App\Http\Controllers;

use App\Models\Article;
use Illuminate\Http\Request;

class LikeController extends Controller
{
    public function toggle(Request $request, Article $article)
    {
        $user = auth()->user();
        $nature = $request->input('nature') == 1 ? true : false;

        // Vérifie si l'utilisateur a déjà un like/dislike sur cet article
        $existing = $article->likes()->where('user_id', $user->id)->first();

        if ($existing) {
            if ($existing->pivot->nature === $nature) {
                // Re-clic sur le même bouton → supprime le like/dislike
                $article->likes()->detach($user->id);
            } else {
                // Clic sur l’autre bouton → change la nature
                $article->likes()->updateExistingPivot($user->id, ['nature' => $nature]);
            }
        } else {
            // Pas de like existant → crée un nouveau
            $article->likes()->attach($user->id, ['nature' => $nature]);
        }

        return back();
    }


}
