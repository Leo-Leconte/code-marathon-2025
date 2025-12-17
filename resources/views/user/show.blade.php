@extends('components.layout.app')

@section('contenu')
    <div class="container mx-auto px-4 py-8">

        {{-- PARTIE 1 : En-tête du profil --}}
        <div class="bg-white shadow rounded-lg p-6 mb-6">
            <div class="flex justify-between items-center">
                <div>
                    <h1 class="text-3xl font-bold">{{ $user->name }}</h1>
                    <p class="text-gray-600">Membre depuis {{ $user->created_at->format('d/m/Y') }}</p>
                </div>

                @auth
                    @if(Auth::id() !== $user->id)
                        <form action="{{ route('user.follow', $user->id) }}" method="POST">
                            @csrf
                            <button type="submit" class="px-4 py-2 rounded text-white {{ $estDejaSuivi ? 'bg-gray-500 hover:bg-gray-600' : 'bg-blue-600 hover:bg-blue-700' }}">
                                {{ $estDejaSuivi ? 'Ne plus suivre' : 'Suivre' }}
                            </button>
                        </form>
                    @endif
                @endauth
            </div>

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

        {{-- Grille principale --}}
        <div class="grid grid-cols-1 md:grid-cols-2 gap-6">

            {{-- PARTIE 2 : Préférences --}}
            <div class="bg-white shadow rounded-lg p-6">
                <h2 class="text-xl font-bold mb-4">Ses préférences</h2>

                @if($preferences->isEmpty())
                    <p class="text-gray-500 italic">Aucune préférence détectée.</p>
                @else
                    <div class="flex flex-wrap gap-2">
                        @foreach($preferences as $pref)
                            <span class="bg-indigo-100 text-indigo-800 px-3 py-1 rounded-full text-sm">
                                {{ $pref->nom ?? $pref->libelle ?? 'Tag' }}
                            </span>
                        @endforeach
                    </div>
                @endif
            </div>

            {{-- PARTIE 3 : Articles aimés --}}
            <div class="bg-white shadow rounded-lg p-6">
                <h2 class="text-xl font-bold mb-4">Articles aimés</h2>

                @if($articlesAimes->isEmpty())
                    <p class="text-gray-500 italic">Aucun article aimé.</p>
                @else
                    <ul class="space-y-3">
                        @foreach($articlesAimes as $article)
                            <li class="border-b pb-2 last:border-0">
                                <a href="{{ route('article.show', $article->id) }}" class="text-blue-600 hover:underline font-semibold">
                                    {{ $article->titre ?? $article->title }}
                                </a>
                            </li>
                        @endforeach
                    </ul>
                @endif
            </div>

            {{-- PARTIE BROUILLONS (Visible uniquement par le propriétaire) --}}
            {{-- Je l'ai mis ici pour qu'il prenne toute la largeur en bas de la grille --}}
            @if(isset($brouillons) && $brouillons->isNotEmpty())
                <div class="col-span-1 md:col-span-2 bg-yellow-50 border border-yellow-200 shadow rounded-lg p-6">
                    <h2 class="text-xl font-bold mb-4 text-yellow-800">
                        🚧 Mes articles en cours de rédaction
                    </h2>
                    <ul class="space-y-3">
                        @foreach($brouillons as $brouillon)
                            <li class="flex justify-between items-center border-b border-yellow-200 pb-2 last:border-0">
                                <span class="font-semibold text-yellow-900">
                                    {{ $brouillon->titre ?? $brouillon->title }}
                                </span>
                                <span class="text-xs font-bold bg-yellow-200 text-yellow-800 px-2 py-1 rounded">
                                    Brouillon
                                </span>
                            </li>
                        @endforeach
                    </ul>
                </div>
            @endif

        </div>
    </div>
@endsection