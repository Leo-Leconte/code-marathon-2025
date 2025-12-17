<x-layout.app :title="$article->titre ?? 'Article'">
    @section('contenu')
        <article>
            <h1>{{ $article->titre ?? 'Titre manquant' }}</h1>
            @if(!empty($article->image))
                <img src="{{ asset($article->image) }}" alt="Image de l'article" >
            @endif
            <p><strong>Résumé :</strong> {{ $article->resume ?? '' }}</p>
            <div>
                {!! nl2br(e($article->texte ?? '')) !!}
            </div>
            <p>Publié le {{ optional($article->created_at)->format('d/m/Y') ?? 'date inconnue' }}</p>
        </article>
    @endsection
</x-layout.app>