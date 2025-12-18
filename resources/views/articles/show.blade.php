<x-layout.app :title="$article->titre ?? 'Article'">
    @section('contenu')
        <div class="page-article">
            @if(!empty($article->image))
                <div class="banniere-article">
                    <img src="{{ asset($article->image) }}" alt="Image de l'article">
                </div>
            @endif

            <div class="contenu-article">
                <div class="col-gauche">
                    {{-- Modification & supression --}}
                    <div class="actions-article">
                        <a href="{{ route('articles.edit', ['article' => $article->id]) }}">[ Modifier ]</a>

                        <form action="{{ route('articles.destroy', ['article' => $article->id]) }}" method="POST" onsubmit="return confirm('Supprimer cet article ?')" style="display: inline;">
                            @csrf
                            @method('DELETE')
                            <button type="submit" style="background: none; border: none; color: red; text-decoration: underline; cursor: pointer;">
                                [ Supprimer ]
                            </button>
                        </form>
                    </div>

                    <h1 class="titre-article">{{ $article->titre ?? 'Titre manquant' }}</h1>

                    @if(!empty($article->caracteristique))
                        <p class="sous-titre-article">{{ $article->caracteristique }}</p>
                    @endif

                    <div class="zone-audio">
                        <p class="titre-musique">Titre musique</p>

                        @if(!empty($article->media))
                            <audio controls preload="none" class="audio-player">
                                <source src="{{ asset($article->media) }}">
                                Votre navigateur ne supporte pas l'élément audio.
                            </audio>
                        @endif

                        <div class="zone-reactions">
                            <div class="reaction">
                                <i class='bx bx-like'></i>
                                <span>{{ $article->likes_count ?? 0 }}</span>
                            </div>

                            <div class="reaction">
                                <i class='bx bx-dislike'></i>
                                <span>{{ $article->dislikes_count ?? 0 }}</span>
                            </div>

                            <div class="reaction">
                                <i class='bx bx-message-rounded-dots'></i>
                                <span>{{ $article->avis ? $article->avis->count() : 0 }}</span>
                            </div>
                        </div>
                    </div>

                    <h2 class="titre-bloc">Caractéristiques et accessibilité</h2>

                    <div class="liste-carac">
                        <div class="ligne-carac">
                            <i class='bx bx-signal-5'></i>
                            <p><strong>Rythme:</strong> {{ $article->rythme->nom ?? 'Non défini' }}</p>
                        </div>

                        <div class="ligne-carac">
                            <i class='bx bx-headphone'></i>
                            <p>{{ $article->accessibilite->nom ?? 'Non défini' }}</p>
                        </div>
                    </div>

                    <div class="bloc-texte">
                        {!! nl2br(e($article->texte ?? '')) !!}
                    </div>

                    <p class="infos-article">
                        Publié le {{ optional($article->created_at)->format('d/m/Y') ?? 'date inconnue' }}
                        @if(!empty($article->updated_at) && $article->updated_at != $article->created_at)
                            • Modifié le {{ optional($article->updated_at)->format('d/m/Y') ?? '' }}
                        @endif
                    </p>

                    <a class="retour-accueil" href="{{ route('accueil') }}">← Retour à l'accueil</a>
                </div>

                <div class="col-droite">
                    <div class="bloc-droite">
                        <h2 class="titre-bloc">Avis de la communauté</h2>

                        @if($article->avis && $article->avis->count() > 0)
                            <div class="liste-commentaires">
                                @foreach($article->avis as $commentaire)
                                    <x-card-commentaire :commentaire="$commentaire" />
                                @endforeach
                            </div>
                        @else
                            <p class="texte-vide">Aucun commentaire pour cet article.</p>
                        @endif
                    </div>

                    <div class="bloc-droite">
                        <h2 class="titre-bloc">Articles similaires du même rythme</h2>

                        @isset($articlesSimilaires)
                            @if($articlesSimilaires->count() > 0)
                                <div class="grille-similaires">
                                    @foreach($articlesSimilaires as $similaire)
                                        <a class="carte-similaire" href="{{ route('articles.show', ['article' => $similaire->id]) }}">
                                            @if(!empty($similaire->image))
                                                <img src="{{ asset($similaire->image) }}" alt="Image article similaire">
                                            @else
                                                <div class="image-vide"></div>
                                            @endif
                                            <div class="texte-similaire">Artiste</div>
                                        </a>
                                    @endforeach
                                </div>
                            @else
                                <p class="texte-vide">Aucun article similaire.</p>
                            @endif
                        @else
                            <p class="texte-vide">Aucun article similaire.</p>
                        @endisset
                    </div>
                </div>
            </div>
        </div>
    @endsection
</x-layout.app>
