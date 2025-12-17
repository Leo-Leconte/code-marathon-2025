<x-layout.app :title="$article->titre ?? 'Article'">
    @section('contenu')
        <article>
            {{-- Modification & supression --}}
            <div>
                <a href="{{ route('articles.create') }}">Créer un nouvel article</a>
                <a href="{{ route('articles.edit', ['article' => $article->id]) }}">[ Modifier ]</a>

                <form action="{{ route('articles.destroy', ['article' => $article->id]) }}" method="POST" onsubmit="return confirm('Supprimer cet article ?')" style="display: inline;">
                    @csrf
                    @method('DELETE')
                    <button type="submit" style="background: none; border: none; color: red; text-decoration: underline; cursor: pointer;">
                        [ Supprimer ]
                    </button>
                </form>
            </div>

            <hr>

            {{-- Titre --}}
            <h1><strong>Titre :</strong> {{ $article->titre ?? 'Titre manquant' }}</h1>
            <p><strong>Vues :</strong> {{ $article->nb_vues ?? 0 }}</p>
            @if(!empty($article->image))
                <p><strong>Image :</strong></p>
                <img src="{{ asset('storage/articles' . $article->image) }}" alt="Image de l'article" >
            @endif
            <p><strong>Caractéristique :</strong> {{$article->caracteristique ?? ''}}</p>
            <p><strong>Résumé :</strong> {{ $article->resume ?? '' }}</p>
            <div>
                <strong>Contenu :</strong> {!! nl2br(e($article->texte ?? '')) !!}
            </div>

            @if(!empty($article->media))
                <p><strong>Audio :</strong></p>
                <audio controls preload="none">
                    <source src="{{ asset($article->media) }}">
                    Votre navigateur ne supporte pas l'élément audio.
                </audio>
            @endif
            {{-- Autre --}}

            <p>
                <strong>Rythme :</strong> {{ $article->rythme->nom ?? 'Non défini' }} |
                <strong>Accessibilité :</strong> {{ $article->accessibilite->nom ?? 'Non défini' }}
            </p>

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