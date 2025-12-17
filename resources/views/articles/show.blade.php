<x-layout.app :title="$article->titre ?? 'Article'">
    @section('contenu')
        <article>
            <h1><strong>Titre :</strong> {{ $article->titre ?? 'Titre manquant' }}</h1>
            <p><strong>Vues :</strong> {{ $article->nb_vues ?? 0 }}</p>
            @if(!empty($article->image))
                <p><strong>Image :</strong></p> <img src="{{ asset($article->image) }}" alt="Image de l'article" >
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
            <p>Publié le {{ optional($article->created_at)->format('d/m/Y') ?? 'date inconnue' }}</p>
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
    @endsection
</x-layout.app>