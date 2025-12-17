<div>
    @if(!empty($article->image))
        {{-- Path des images fonctionnel --}}
        <img src="{{ str_starts_with($article->image, '/') ? asset($article->image) : asset('storage/' . $article->image) }}" alt="Image">
    @endif

    <h2>{{ $article->titre }}</h2>
    <p>{{ $article->resume }}</p>

    <p>
        Rythme : {{ $article->rythme->nom ?? '' }} <br>
        Accessibilité : {{ $article->accessibilite->nom ?? '' }}
    </p>

    <a href="{{ route('article.show', $article->id) }}">Lire l'article</a>
</div>