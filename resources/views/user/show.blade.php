@extends('layout.app')

@section('content')
    <div class="container mx-auto px-4 py-8">

        {{-- PARTIE 1 : En-tête du profil --}}
        <div class="bg-white shadow rounded-lg p-6 mb-6">
            <div class="flex justify-between items-center">
                <div>
                    <h1 class="text-3xl font-bold">{{ $user->name }}</h1>
                    <p class="text-gray-600">Membre depuis {{ $user->created_at->format('d/m/Y') }}</p>
                </div>

                {{-- BOUTON SUIVRE / NE PLUS SUIVRE --}}
                {{-- On affiche le bouton seulement si on est connecté et si ce n'est pas notre propre profil --}}
                @auth
                    @if(Auth::id() !== $user->id)
                        <form action="{{ route('user.follow', $user->id) }}" method="POST">
                            @csrf
                            {{-- Change le style du bouton selon l'état (Bleu pour suivre, Gris pour ne plus suivre) --}}
                            <button type="submit" class="px-4 py-2 rounded text-white {{ $estDejaSuivi ? 'bg-gray-500 hover:bg-gray-600' : 'bg-blue-600 hover:bg-blue-700' }}">
                                {{ $estDejaSuivi ? 'Ne plus suivre' : 'Suivre' }}
                            </button>
                        </form>
                    @endif
                @endauth
            </div>

            {{-- STATISTIQUES (Abonnés / Abonnements) --}}
            <div class="flex gap-6 mt-4 border-t pt-4">
                <div class="text-center">
                    <span class="block text-xl font-bold">{{ $nbSuiveurs }}</span>
                    <span class="text-gray-500 text-sm">Abonnés</span>
                </div>
                <div class="text-center">
                    <span class="block text-xl font-bold">{{ $nbSuivis }}</span>
                    <span class="text-gray-500 text-sm">Abonnements</span>
                </div>
            </div>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-2 gap-6">

            {{-- PARTIE 2 : Préférences (Rythmes et Ambiances) --}}
            <div class="bg-white shadow rounded-lg p-6">
                <h2 class="text-xl font-bold mb-4">Ses préférences</h2>

                @if($preferences->isEmpty())
                    <p class="text-gray-500 italic">Aucune préférence détectée pour le moment.</p>
                @else
                    <div class="flex flex-wrap gap-2">
                        @foreach($preferences as $pref)
                            {{-- Affiche le nom de la caractéristique (Tag) --}}
                            {{-- ATTENTION : Vérifie si le champ s'appelle 'nom', 'libelle' ou 'label' dans ta table --}}
                            <span class="bg-indigo-100 text-indigo-800 px-3 py-1 rounded-full text-sm">
                            {{ $pref->nom ?? $pref->libelle ?? 'Nom inconnu' }}
                        </span>
                        @endforeach
                    </div>
                @endif
            </div>

            {{-- PARTIE 3 : Articles aimés --}}
            <div class="bg-white shadow rounded-lg p-6">
                <h2 class="text-xl font-bold mb-4">Articles aimés</h2>

                @if($articlesAimes->isEmpty())
                    <p class="text-gray-500 italic">Cet utilisateur n'a pas encore aimé d'articles.</p>
                @else
                    <ul class="space-y-3">
                        @foreach($articlesAimes as $article)
                            <li class="border-b pb-2 last:border-0">
                                {{-- Lien vers l'article (Adapte la route si besoin, ex: 'articles.show') --}}
                                {{-- Je suppose ici que tu as une route nommée 'articles.show' --}}
                                {{-- <a href="{{ route('articles.show', $article->id) }}" class="text-blue-600 hover:underline font-semibold"> --}}
                                {{ $article->titre ?? $article->title }}
                                {{-- </a> --}}

                                {{-- Si tu n'as pas encore la route article, décommente la ligne ci-dessous juste pour tester l'affichage --}}
                                <span class="font-semibold">{{ $article->titre ?? $article->title }}</span>
                            </li>
                        @endforeach
                    </ul>
                @endif
            </div>
        </div>
    </div>
@endsection