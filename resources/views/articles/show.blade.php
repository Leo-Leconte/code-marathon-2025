<x-layout.app :title="$article->titre ?? 'Article'">
    @section('contenu')
        <div class="page-article">
            @if(!empty($article->image))
                <div class="banniere-article">
                    <img
                        src="{{ str_starts_with($article->image, '/') ? asset($article->image) : asset('storage/' . $article->image) }}"
                        alt="{{ $article->titre }}"
                    >
                </div>
            @endif

            {{-- bouton ajout article (au-dessus de la barre de filtres) --}}
            <a href="{{ route('articles.create') }}" class="bouton-ajout-article">
                Ajoute ton propre article !
            </a>

            {{-- barre de filtres --}}
            <div class="barre-filtres">
                <span class="label-filtre">Afficher votre recherche :</span>

                <div class="filtres">
                    <a class="filtre" href="{{ route('articles', ['accessibilite_id' => optional($article->accessibilite)->id]) }}">
                        Accessibilité ▼
                    </a>

                    <a class="filtre" href="{{ route('articles', ['rythme_id' => optional($article->rythme)->id]) }}">
                        Rythme ▼
                    </a>

                    <a class="filtre" href="{{ route('articles', ['conclusion_id' => optional($article->conclusion)->id]) }}">
                        Conclusion ▼
                    </a>

                    <a class="filtre" href="{{ route('articles', ['tri' => 'recents']) }}">
                        Les plus récents ▼
                    </a>
                </div>
            </div>

            <div class="contenu-article">
                {{-- COLONNE GAUCHE --}}
                <div class="col-gauche">
                    {{-- actions --}}
                    <div class="actions-article">
                        <a href="{{ route('articles.edit', ['article' => $article->id]) }}" class="btn-annuler">
                            Modifier
                        </a>

                        <form
                            action="{{ route('articles.destroy', ['article' => $article->id]) }}"
                            method="POST"
                            onsubmit="return confirm('Supprimer cet article ?')"
                            style="display:inline;"
                        >
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="btn-supprimer">Supprimer</button>
                        </form>
                    </div>

                    <h1 class="titre-article">{{ $article->titre ?? 'Titre manquant' }}</h1>

                    <p class="infos-article">
                        {{ $article->nb_vues }} vue{{ $article->nb_vues > 1 ? 's' : '' }}
                    </p>

                    @if(!empty($article->resume))
                        <p class="sous-titre-article">{{ $article->resume }}</p>
                    @endif

                    {{-- lecteur audio --}}
                    @if(!empty($article->media))
                        @php
                            if (str_starts_with($article->media, 'http')) {
                                $urlAudio = $article->media;
                            } elseif (str_starts_with($article->media, '/')) {
                                $urlAudio = asset($article->media);
                            } else {
                                $urlAudio = asset('storage/' . $article->media);
                            }
                        @endphp

                        <div class="zone-audio">
                            <p class="titre-musique">Extrait audio</p>

                            <audio controls preload="none" class="audio-player">
                                <source src="{{ $urlAudio }}" type="audio/mpeg">
                                Votre navigateur ne supporte pas l'élément audio.
                            </audio>

                            <x-card-like-button :article="$article" />
                        </div>
                    @endif

                    <h2 class="titre-bloc">Caractéristiques</h2>

                    <div class="liste-carac">
                        <div class="ligne-carac">
                            <i class='bx bx-signal-5'></i>
                            <p>{{ $article->rythme->nom ?? 'Non défini' }}</p>
                        </div>

                        <div class="ligne-carac">
                            <i class='bx bx-headphone'></i>
                            <p>{{ $article->accessibilite->nom ?? 'Non défini' }}</p>
                        </div>
                    </div>

                    <div class="bloc-texte">
                        {!! nl2br(e($article->texte ?? '')) !!}
                    </div>

                    {{-- badges (si tu veux les garder) --}}
                    <div class="caracteristiques">
                        <p>Rythme :</p>
                        <a href="{{ route('articles', ['rythme_id' => optional($article->rythme)->id]) }}">
                            <x-caracteristique-badge :article="$article" key="rythme.texte"/>
                        </a>

                        <p>Accessibilité :</p>
                        <a href="{{ route('articles', ['accessibilite_id' => optional($article->accessibilite)->id]) }}">
                            <x-caracteristique-badge :article="$article" key="accessibilite.texte"/>
                        </a>

                        <p>Conclusion :</p>
                        <a href="{{ route('articles', ['conclusion_id' => optional($article->conclusion)->id]) }}">
                            <x-caracteristique-badge :article="$article" key="conclusion.texte"/>
                        </a>
                    </div>

                    <p class="infos-article">
                        Publié le {{ optional($article->created_at)->format('d/m/Y') ?? 'date inconnue' }}
                    </p>

                    <a class="retour-accueil" href="{{ route('accueil') }}">← Retour à l'accueil</a>
                </div>

                {{-- COLONNE DROITE --}}
                <div class="col-droite">
                    <div class="bloc-droite">
                        <h2 class="titre-bloc">Commentaires</h2>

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

                    {{-- si tu as "articles similaires" dans ta maquette, tu peux ajouter un autre bloc ici --}}
                    {{-- <div class="bloc-droite"> ... </div> --}}
                </div>
            </div>
        </div>
    @endsection
</x-layout.app>
