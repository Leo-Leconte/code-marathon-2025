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
                                Supprimer
                            </button>
                        </form>
                    </div>
                </div>
            </div>
            <hr>

            {{-- Titre --}}
            <h1>{{ $article->titre ?? 'Titre manquant' }}</h1>

            <p>
                {{--  vue avec ou sans s --}}
                {{ $article->nb_vues }} vue{{ $article->nb_vues > 1 ? 's' : '' }}
            </p>

            {{-- Image --}}
            @if(!empty($article->image))
                <div>
                    {{-- On vérifie si le chemin commence par '/' (donc c'est un Seeder) ou non (donc c'est un Upload), sans ça ça ne peut absolument pas fonctionner j'ai l'impression d'avoir tout essayé x) --}}
                    <img src="{{ str_starts_with($article->image, '/') ? asset($article->image) : asset('storage/' . $article->image) }}" alt="{{ $article->titre }}">
                </div>
            @endif

            {{-- Lecteur Audio --}}
            @if(!empty($article->media))
                <div>
                    @php
                        if (str_starts_with($article->media, 'http')) {
                            $urlAudio = $article->media; // On garde l'URL donc telle quelle
                        } elseif (str_starts_with($article->media, '/')) {
                            $urlAudio = asset($article->media); // Seeder donc local
                        } else {
                            $urlAudio = asset('storage/' . $article->media); // Uploaded donc par l'utilisateur
                        }
                    @endphp
                    <p>Audio :</p>
                    <audio controls>
                        <source src="{{ $urlAudio }}" type="audio/mpeg">
                        Votre navigateur ne supporte pas l'élément audio.
                    </audio>
                </div>
            @endif

            {{-- Résumé --}}
            <p><strong>Résumé :</strong> {{ $article->resume ?? '' }}</p>

            {{-- Corps de l'article --}}
            <div>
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

    @endsection
</x-layout.app>