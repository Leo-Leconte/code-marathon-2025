@extends('components.layout.app')

@section('contenu')
    <div class="page-profil">

        <h1 class="titre-profil">Rédacteur</h1>

        <div class="profil-grille-haut">
            <div class="profil-col-gauche">
                <p class="label-profil">Nom d’utilisateur</p>

                <div class="profil-carte">
                    <div class="profil-haut-carte">
                        <div class="profil-image">
                            @if(isset($user)&& $user->avatar&& file_exists(public_path('storage/' . $user->avatar)))
                                <img src="{{ asset('storage/' . $user->avatar) }}" alt="Avatar de {{ $user->name }}">
                            @else
                                <img src="{{ Vite::asset('resources/images/no-profile-picture.png') }}" alt="Avatar par défaut">
                            @endif
                        </div>

                        <div class="profil-infos">
                            <h2 class="nom-profil">{{ $user->name }}</h2>

                            @if(Auth::id() === $user->id)
                                <a class="lien-profil" href="{{ route('user.edit', $user->id) }}">
                                    ⚙️ Modifier mon profil
                                </a>
                            @endif

                            <p class="date-profil">Membre depuis le {{ $user->created_at->format('d/m/Y') }}</p>
                        </div>

                        <div class="profil-actions">
                            <x-follow-button :user="$user" :estDejaSuivi="$estDejaSuivi"/>
                        </div>
                    </div>

                    <div class="profil-stats">
                        <div class="stat-item">
                            <x-stat-badge :user="$user" :value="$nbSuiveurs" string="Abonnés" route="user.followers"/>
                        </div>
                        <div class="stat-item">
                            <x-stat-badge :user="$user" :value="$nbSuivis" string="Abonnements" route="user.followings"/>
                        </div>
                    </div>
                </div>
            </div>

            <div class="profil-col-droite">
                <div class="bloc-profil bloc-profil-scroll">
                    <h2 class="titre-bloc-profil">Ses articles</h2>

                    @if($articlesAimes->isEmpty())
                        <p class="texte-vide">Cet utilisateur n'a pas encore aimé d'articles.</p>
                    @else
                        <div class="liste-lignes">
    @foreach($articlesAimes as $article)
        <a class="ligne-article" href="{{ route('article.show', $article->id) }}">
            <div class="mini-image">
                @if($article->image)
                    <img src="{{ asset($article->image) }}" alt="img">
                @else
                    <div class="mini-image-vide">?</div>
                @endif
            </div>

            <div class="ligne-texte">
                <div class="ligne-titre">{{ $article->titre }}</div>
                <div class="ligne-resume">{{ Str::limit($article->resume, 60) }}</div>
            </div>

            <div class="ligne-icones">
                <i class='bx bx-like'></i>
                <i class='bx bx-dislike'></i>
            </div>
        </a>
    @endforeach
</div>

                    @endif
                </div>
            </div>
        </div>

        <div class="profil-grille-bas">
            <div class="bloc-profil">
                <h2 class="titre-bloc-profil">Liste de suivis</h2>

                <div class="grille-suivis">
                    <a class="carte-suivi" href="{{ route('user.followings', $user->id) }}">
                        <div class="img-suivi">
                            <img src="{{ Vite::asset('resources/images/no-profile-picture.png') }}" alt="Avatar">
                        </div>
                        <div class="nom-suivi">Nom utilisateur</div>
                    </a>

                    <a class="carte-suivi" href="{{ route('user.followings', $user->id) }}">
                        <div class="img-suivi">
                            <img src="{{ Vite::asset('resources/images/no-profile-picture.png') }}" alt="Avatar">
                        </div>
                        <div class="nom-suivi">Nom utilisateur</div>
                    </a>

                    <a class="carte-suivi" href="{{ route('user.followings', $user->id) }}">
                        <div class="img-suivi">
                            <img src="{{ Vite::asset('resources/images/no-profile-picture.png') }}" alt="Avatar">
                        </div>
                        <div class="nom-suivi">Nom utilisateur</div>
                    </a>

                    <a class="carte-suivi" href="{{ route('user.followings', $user->id) }}">
                        <div class="img-suivi">
                            <img src="{{ Vite::asset('resources/images/no-profile-picture.png') }}" alt="Avatar">
                        </div>
                        <div class="nom-suivi">Nom utilisateur</div>
                    </a>

                    <a class="carte-suivi" href="{{ route('user.followings', $user->id) }}">
                        <div class="img-suivi">
                            <img src="{{ Vite::asset('resources/images/no-profile-picture.png') }}" alt="Avatar">
                        </div>
                        <div class="nom-suivi">Nom utilisateur</div>
                    </a>

                    <a class="carte-suivi" href="{{ route('user.followings', $user->id) }}">
                        <div class="img-suivi">
                            <img src="{{ Vite::asset('resources/images/no-profile-picture.png') }}" alt="Avatar">
                        </div>
                        <div class="nom-suivi">Nom utilisateur</div>
                    </a>
                </div>
            </div>

            <div class="bloc-profil bloc-profil-scroll">
                <h2 class="titre-bloc-profil">Followers/suivis</h2>

                <div class="liste-lignes">
                    <a class="ligne-follow" href="{{ route('user.followers', $user->id) }}">
                        <div class="follow-gauche">
                            <i class='bx bx-user-circle'></i>
                            <span>Nom de la personne qui le suis</span>
                        </div>
                        <i class='bx bx-chevron-right'></i>
                    </a>

                    <a class="ligne-follow" href="{{ route('user.followers', $user->id) }}">
                        <div class="follow-gauche">
                            <i class='bx bx-user-circle'></i>
                            <span>Nom de la personne qui le suis</span>
                        </div>
                        <i class='bx bx-chevron-right'></i>
                    </a>

                    <a class="ligne-follow" href="{{ route('user.followers', $user->id) }}">
                        <div class="follow-gauche">
                            <i class='bx bx-user-circle'></i>
                            <span>Nom de la personne qui le suis</span>
                        </div>
                        <i class='bx bx-chevron-right'></i>
                    </a>

                    <a class="ligne-follow" href="{{ route('user.followers', $user->id) }}">
                        <div class="follow-gauche">
                            <i class='bx bx-user-circle'></i>
                            <span>Nom de la personne qui le suis</span>
                        </div>
                        <i class='bx bx-chevron-right'></i>
                    </a>
                </div>
            </div>
        </div>

        <div class="bloc-profil">
            <h2 class="titre-bloc-profil">Ses préférences</h2>

            @if($preferences->isEmpty())
                <p class="texte-vide">Aucune préférence détectée pour le moment.</p>
            @else
                <div class="liste-tags">
                    @foreach($preferences as $pref)
                        <span class="tag-pref">
                            {{ $pref->nom ?? $pref->libelle ?? 'Tag' }}
                        </span>
                    @endforeach
                </div>
            @endif
        </div>

        @if(isset($brouillons) && $brouillons->isNotEmpty())
            <div class="bloc-profil">
                <h2 class="titre-bloc-profil">Mes articles en cours de rédaction</h2>
                <p class="texte-vide">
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
                <div class="grille-brouillons">
                    @foreach($brouillons as $brouillon)
                        <x-card-article :article="$brouillon" />
                    @endforeach
                </div>
            </div>
        @endif

    </div>
@endsection
