@props(['article', 'title', 'imageUrl', 'linkUrl', 'linkText'])

<div class="carte-populaire" data-article-id="{{ $article->id ?? '' }}">
    <div style="display: flex; flex-direction: column; height: 100%;">

        {{-- Logique de ton image (le fix storage) avec la classe CSS de dev --}}
        @if(isset($article) && !empty($article->image))
            @php
                $cheminImage = str_starts_with($article->image, '/')
                               ? asset($article->image)
                               : asset('storage/' . $article->image);
            @endphp
            <img src="{{ $cheminImage }}" alt="{{ $article->titre }}" class="image-article">
        @elseif(isset($imageUrl))
            <img src="{{ $imageUrl }}" alt="Image" class="image-article">
        @endif

        <div class="bas-carte">
            <div class="texte-article">
                <h2 style="font-size: 14px; font-weight: bold; margin:0;">
                    {{ $article->titre ?? ($title ?? 'Titre') }}
                </h2>
                {{-- Ton résumé avec la limite de dev --}}
                <p style="margin:0; opacity: 0.8;">
                    {{ Str::limit($article->resume ?? ($slot ?? 'Résumé absent'), 40) }}
                </p>
                {{-- Tes infos Rythme et Accessibilité (discret pour pas casser le design) --}}
                <small style="display:block; margin-top:5px; font-size:10px;">
                    {{ $article->rythme->nom ?? '' }} | {{ $article->accessibilite->nom ?? '' }}
                </small>
            </div>

            @if(isset($article))
                <a href="{{ route('article.show', ['article' => $article->id]) }}" class="bouton-article bouton-bleu">
                    Lire
                </a>
            @elseif(isset($linkUrl) && isset($linkText))
                <a href="{{ $linkUrl }}" class="bouton-article bouton-bleu">
                    {{ $linkText }}
                </a>
            @endif
        </div>
    </div>
</div>