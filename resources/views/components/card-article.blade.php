<div class="article-card" data-article-id="{{ $article->id ?? '' }}">
    <div>
        @if(isset($article) && !empty($article->image))
            <img src="{{ asset('storage/articles' . $article->image) }}" alt="{{ $article->titre }}">
        @elseif(isset($imageUrl))
            <img src="{{ $imageUrl }}" alt="Image">
        @endif
        <div>
            <h2>{{ $article->titre ?? ($title ?? 'Titre') }}</h2>
            <div class="card-resume">
                @markdown($article->resume ?? ($slot ?? 'Résumé absent'))
            </div>
            @if(isset($article))
                <a href="{{ route('article.show', ['article' => $article->id]) }}">Lire l'article</a>
            @elseif(isset($linkUrl) && isset($linkText))
                <a href="{{ $linkUrl }}">{{ $linkText }}</a>
            @endif
        </div>
    </div>
</div>