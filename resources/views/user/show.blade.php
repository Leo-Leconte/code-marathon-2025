@extends('components.layout.app')

@section('contenu')
    <div>
        {{-- 1. EN-TÊTE DU PROFIL --}}
        <div>
            <div>
                <div>
                    <h1>{{ $user->name }}</h1>
                    @if(Auth::id() === $user->id)
                        <a href="{{ route('user.edit', $user->id) }}">
                            ⚙️ Modifier mon profil
                        </a>
                    @endif
                    <p>Membre depuis le {{ $user->created_at->format('d/m/Y') }}</p>
                </div>

                <x-follow-button :user="$user" :estDejaSuivi="$estDejaSuivi"/>
            </div>

            {{-- Statistiques --}}
            <div>
                <div>
                    <x-stat-badge :user="$user" :value="$nbSuiveurs" string="Abonnés" route="user.followers"/>
                </div>
                <div>
                    <x-stat-badge :user="$user" :value="$nbSuivis" string="Abonnements" route="user.followings"/>
                </div>
            </div>
            <div>
            <div>
                {{-- COLONNE GAUCHE (1/3) : Préférences --}}
                <div>
                    <h2>Ses préférences</h2>

                    @if($preferences->isEmpty())
                        <p>Aucune préférence détectée pour le moment.</p>
                    @else
                        <div>
                            @foreach($preferences as $pref)
                                <span>
                                    {{ $pref->nom ?? $pref->libelle ?? 'Tag' }}
                                </span>
                            @endforeach
                        </div>
                    @endif
                </div>
            </div>
                @if(isset($brouillons) && $brouillons->isNotEmpty())
                    {{-- COLONNE DROITE (2/3) : Articles --}}
                    <div>
                        <h2>Mes articles en cours de rédaction</h2>
                        <p>
                            Ces articles ne sont pas encore visibles par les autres utilisateurs.
                        </p>

                        <div>
                            @foreach($brouillons as $brouillon)
                                <x-card-article :article="$brouillon" />
                            @endforeach
                        </div>
                    </div>

                @endif

                {{-- PROFILS SIMILAIRES --}}
                <div>
                    <h2>Profils similaires</h2>

                    @if($profilsSimilaires->isEmpty())
                        <p>Aucun profil similaire trouvé.</p>
                    @else
                        <div>
                            @foreach($profilsSimilaires as $profil)
                                <x-card-user :user="$profil" />
                                <x-follow-button :user="$profil" :estDejaSuivi="Auth::check() ? $profil->suiveurs->contains(Auth::id()) : false"/>
                            @endforeach
                        </div>
                    @endif
                </div>

                <div>
                    {{-- 3. ARTICLES AIMÉS / PUBLIÉS --}}
                    <h2>Articles aimés</h2>

                    @if($articlesAimes->isEmpty())
                        <p>Cet utilisateur n'a pas encore aimé d'articles.</p>
                    @else
                        <div>
                            @foreach($articlesAimes as $article)
                                <x-card-article :article="$article" />
                            @endforeach
                        </div>
                    @endif
                </div>

            </div>
        </div>
    </div>
@endsection