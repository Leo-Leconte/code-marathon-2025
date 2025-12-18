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
                            <p>
                                <a href="{{ route('articles', ['rythme_id' => optional($article->rythme)->id]) }}">
                                    <x-caracteristique-badge :article="$article" key="rythme.texte"/>
                                </a>
                            </p>
                        </div>

                        <div class="ligne-carac">
                            <i class='bx bx-headphone'></i>
                            <p>
                                <a href="{{ route('articles', ['accessibilite_id' => optional($article->accessibilite)->id]) }}">
                                    <x-caracteristique-badge :article="$article" key="accessibilite.texte"/>
                                </a>
                            </p>
                        </div>

                        <div class="ligne-carac">
                            <i class='bx bx-check-circle'></i>
                            <p>
                                <a href="{{ route('articles', ['conclusion_id' => optional($article->conclusion)->id]) }}">
                                    <x-caracteristique-badge :article="$article" key="conclusion.texte"/>
                                </a>
                            </p>
                        </div>
                    </div>

                    <div class="bloc-texte">
                        {!! \App\Helpers\Markdown::parse($article->texte ?? '') !!}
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

                        {{-- ajout commentaire --}}
                        @auth
                            <form class="form-commentaire" action="{{ route('articles.commentaires.store', $article) }}" method="POST">
                                @csrf

                                <textarea
                                    name="contenu"
                                    rows="4"
                                    required
                                    placeholder="Écrivez votre commentaire..."
                                ></textarea>

                                <button type="submit">Publier</button>
                            </form>
                        @endauth
                    </div>

                    {{-- si tu as "articles similaires" dans ta maquette, tu peux ajouter un autre bloc ici --}}
                    {{-- <div class="bloc-droite"> ... </div> --}}
                </div>
            </div>
        </div>
        <x-card-like-button :article="$article" />

        <section>
            <h3>Ajouter un commentaire</h3>

            <form action="{{ route('articles.commentaires.store', $article) }}" method="POST">
                @csrf

                <textarea
                        name="contenu"
                        rows="4"
                        required
                        placeholder="Écrivez votre commentaire..."
                ></textarea>

                <button type="submit">
                    Publier
                </button>
            </form>
        </section>

        @if(isset($articlesSimilaires) && $articlesSimilaires->count())
            <div class="bloc-droite">
                <h2 class="titre-bloc">Articles en rapport</h2>

                <div class="liste-articles-similaires">
                    @foreach($articlesSimilaires as $similaire)
                        <x-card-article :article="$similaire" />
                    @endforeach
                </div>
            </div>
        @endif


    @endsection
</x-layout.app>
