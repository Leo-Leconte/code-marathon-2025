<x-layout.app :title="$article->titre ?? 'Article'">
    @section('contenu')
        <div class="page-article">
            @if(!empty($article->image))
                <div class="banniere-article">
                    <img src="{{ str_starts_with($article->image, '/') ? asset($article->image) : asset('storage/' . $article->image) }}" alt="{{ $article->titre }}">
                </div>
            @endif

            <div class="contenu-article">
                <div class="col-gauche">
                    {{-- Modification & supression --}}
                    <div class="actions-article">
                        <a href="{{ route('articles.edit', ['article' => $article->id]) }}" class="btn-annuler">Modifier</a>

                        <form action="{{ route('articles.destroy', ['article' => $article->id]) }}" method="POST" onsubmit="return confirm('Supprimer cet article ?')" style="display: inline;">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="btn-supprimer">Supprimer</button>
                        </form>
                    </div>
                </div>
            </div>
                    <h1 class="titre-article">{{ $article->titre ?? 'Titre manquant' }}</h1>

            <p>
                {{--  vue avec ou sans s --}}
                {{ $article->nb_vues }} vue{{ $article->nb_vues > 1 ? 's' : '' }}
            </p>

                    @if(!empty($article->resume))
                        <p class="sous-titre-article">{{ $article->resume }}</p>
                    @endif

                    {{-- Lecteur Audio --}}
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

            {{-- Rythme--}}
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

            <p>Publié le {{ optional($article->created_at)->format('d/m/Y') ?? 'date inconnue' }}</p>

            <p>
                <a href="{{ route('accueil') }}">← Retour à l'accueil</a>
            </p>
        </article>
        <section>
            <h2>Commentaires</h2>
            @if($article->avis && $article->avis->count() > 0)
                <div>
                    @foreach($article->avis as $commentaire)
                        <x-card-commentaire :commentaire="$commentaire"/>
                    @endforeach
                </div>
            @else
                <p>Aucun commentaire pour cet article.</p>
            @endif
        </section>

        <x-card-like-button :article="$article" />

    @endsection
</x-layout.app>