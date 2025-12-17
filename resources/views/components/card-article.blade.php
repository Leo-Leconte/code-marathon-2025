<article class="carte-populaire">
    @if(isset($article) && !empty($article->image))
        <img class="image-article" src="{{ asset($article->image) }}" alt="{{ $article->titre }}">
    @elseif(isset($imageUrl))
        <img class="image-article" src="{{ $imageUrl }}" alt="Image">
    @endif

    <div class="bas-carte">
        <p class="texte-article">
            {{ $article->titre ?? ($title ?? 'Titre') }}
        </p>

        @if(isset($article))
            <a class="bouton-article bouton-bleu" href="{{ route('article.show', ['article' => $article->id]) }}">
                Lire l'article
            </a>
        @elseif(isset($linkUrl) && isset($linkText))
            <a class="bouton-article bouton-bleu" href="{{ $linkUrl }}">
                {{ $linkText }}
            </a>
        @endif
    </div>
</article>
