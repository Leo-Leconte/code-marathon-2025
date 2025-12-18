@extends('components.layout.app')

@section('contenu')
    <div class="container mx-auto px-4 py-8">

        {{-- 1. EN-TÊTE DU PROFIL --}}
        <div class="bg-white shadow rounded-lg p-6 mb-6">
            <div class="flex justify-between items-center">
                <div>
                    <h1 class="text-3xl font-bold text-gray-800">{{ $user->name }}</h1>
                    @if(Auth::id() === $user->id)
                        <a href="{{ route('user.edit', $user->id) }}" class="text-sm bg-gray-200 text-gray-700 px-3 py-1 rounded hover:bg-gray-300 ml-4">
                            ⚙️ Modifier mon profil
                        </a>
                    @endif
                    <p class="text-gray-600">Membre depuis le {{ $user->created_at->format('d/m/Y') }}</p>
                </div>

                {{-- Bouton Suivre / Ne plus suivre (Caché si c'est mon propre profil) --}}
                @auth
                    @if(Auth::id() !== $user->id)
                        <form action="{{ route('user.follow', $user->id) }}" method="POST">
                            @csrf
                            <button type="submit"
                                    class="px-4 py-2 rounded text-white transition duration-300 {{ $estDejaSuivi ? 'bg-gray-500 hover:bg-gray-600' : 'bg-blue-600 hover:bg-blue-700' }}">
                                {{ $estDejaSuivi ? 'Ne plus suivre' : 'Suivre' }}
                            </button>
                        </form>
                    @endif
                @endauth
            </div>

            {{-- Statistiques --}}
            <div class="flex gap-8 mt-6 border-t pt-4">
                <div>
                    <a href="{{ route('user.followers', $user->id) }}" class="text-center hover:bg-gray-50 p-2 rounded">
                        <span class="block text-2xl font-bold text-indigo-600">{{ $nbSuiveurs }}</span>
                        <span class="text-gray-500 text-sm uppercase tracking-wide">Abonnés</span>
                    </a>
                </div>
                <div>
                    <a href="{{ route('user.followings', $user->id) }}" class="text-center hover:bg-gray-50 p-2 rounded">
                        <span class="block text-2xl font-bold text-indigo-600">{{ $nbSuivis }}</span>
                        <span class="text-gray-500 text-sm uppercase tracking-wide">Abonnements</span>
                    </a>
                </div>

                <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">

                    {{-- COLONNE GAUCHE (1/3) : Préférences --}}
                    <div class="lg:col-span-1 space-y-6">
                        <div class="bg-white shadow rounded-lg p-6">
                            <h2 class="text-xl font-bold mb-4 text-gray-800 border-b pb-2">Ses préférences</h2>

                            @if($preferences->isEmpty())
                                <p class="text-gray-500 italic text-sm">Aucune préférence détectée pour le moment.</p>
                            @else
                                <div class="flex flex-wrap gap-2">
                                    @foreach($preferences as $pref)
                                        <span class="bg-indigo-100 text-indigo-800 px-3 py-1 rounded-full text-xs font-semibold">
                                    {{ $pref->nom ?? $pref->libelle ?? 'Tag' }}
                                </span>
                                    @endforeach
                                </div>
                            @endif
                        </div>
                    </div>

                    {{-- COLONNE DROITE (2/3) : Articles --}}
                    <div class="lg:col-span-2 space-y-6">

                        {{-- SECTION BROUILLONS (Visible uniquement si c'est MON profil) --}}
                        @if(isset($brouillons) && $brouillons->isNotEmpty())

                            <div style="margin-top: 60px; border-top: 1px solid rgba(255,255,255,0.1); padding-top: 40px;">
                                <h2 class="titre-section">📝 Mes articles en cours de rédaction</h2>
                                <p style="text-align: center; color: #aaa; margin-bottom: 30px;">
                                    Ces articles ne sont pas encore visibles par les autres utilisateurs.
                                </p>

                                {{-- On réutilise ta grille CSS existante --}}
                                <div class="grille-articles">
                                    @foreach($brouillons as $brouillon)
                                        {{-- On utilise le composant carte avec ton design bleu --}}
                                        <x-card-article :article="$brouillon" />
                                    @endforeach
                                </div>
                            </div>

                        @endif

                        {{-- ... (Le reste de ta page, ex: Articles aimés) ... --}}

                        {{-- 3. ARTICLES AIMÉS / PUBLIÉS --}}
                        <div class="bg-white shadow rounded-lg p-6">
                            <h2 class="text-xl font-bold mb-4 text-gray-800 border-b pb-2">Articles aimés</h2>

                            @if($articlesAimes->isEmpty())
                                <p class="text-gray-500 italic">Cet utilisateur n'a pas encore aimé d'articles.</p>
                            @else
                                <div class="grid gap-4">
                                    @foreach($articlesAimes as $article)
                                        <div class="flex items-center gap-4 p-3 hover:bg-gray-50 rounded transition">
                                            {{-- Image miniature (optionnel) --}}
                                            @if($article->image)
                                                <img src="{{ asset($article->image) }}" class="w-16 h-16 object-cover rounded" alt="img">
                                            @else
                                                <div class="w-16 h-16 bg-gray-200 rounded flex items-center justify-center text-gray-400">?</div>
                                            @endif

                                            <div>
                                                <a href="{{ route('article.show', $article->id) }}" class="text-lg font-semibold text-blue-600 hover:underline">
                                                    {{ $article->titre }}
                                                </a>
                                                <p class="text-sm text-gray-500">
                                                    {{ Str::limit($article->resume, 60) }}
                                                </p>
                                            </div>
                                        </div>
                                    @endforeach
                                </div>
                            @endif
                        </div>

                    </div>
                </div>
            </div>
@endsection