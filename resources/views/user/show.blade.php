@extends('components.layout.app')

@section('contenu')
    <div>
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
            <div>

                @if(isset($brouillons) && $brouillons->isNotEmpty())
                    <div>
                        <h2>
                            🚧 Mes articles en cours de rédaction
                        </h2>
                        <ul class="space-y-3">
                            @foreach($brouillons as $brouillon)
                                <li>
                                    <span>
                                        {{ $brouillon->titre ?? 'Sans titre' }}
                                    </span>
                                    <span>
                                        Brouillon
                                    </span>
                                </li>
                            @endforeach
                        </ul>
                    </div>
                @endif

                <div>
                    <h2>Articles aimés</h2>

                    @if($articlesAimes->isEmpty())
                        <p>Cet utilisateur n'a pas encore aimé d'articles.</p>
                    @else
                        <div>
                            @foreach($articlesAimes as $article)
                                <div>
                                    @if($article->image)
                                        <img src="{{ asset($article->image) }}" alt="img">
                                    @else
                                        <div>?</div>
                                    @endif

                                    <div>
                                        <a href="{{ route('article.show', $article->id) }}">
                                            {{ $article->titre }}
                                        </a>
                                        <p>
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