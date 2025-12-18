@props(['article', 'title', 'imageUrl', 'linkUrl', 'linkText', 'compact' => false])

<div class="carte-populaire" data-article-id="{{ $article->id ?? '' }}">
    <div style="display: flex; flex-direction: column; height: 100%;">

        {{-- Logique de l'image avec CSS --}}
        @if(isset($article) && !empty($article->image))
            @php
                $cheminImage = str_starts_with($article->image, '/')
                               ? asset($article->image)
                               : asset('storage/' . $article->image);
            @endphp
            <img src="{{ $cheminImage }}" alt="{{ $article->titre }}"
                 class="image-article {{ $compact ? 'image-article-compact' : '' }}">
        @elseif(isset($imageUrl))
            <img src="{{ $imageUrl }}" alt="Image"
                 class="image-article {{ $compact ? 'image-article-compact' : '' }}">
        @endif

        <div class="bas-carte">
            <div class="texte-article">
                <h2 style="font-size: 14px; font-weight: bold; margin:0;">
                    {{ $article->titre ?? ($title ?? 'Titre') }}
                </h2>
                {{-- Résumé --}}
                <p style="margin:0; opacity: 0.8;">
                    {{ Str::limit($article->resume ?? ($slot ?? 'Résumé absent'), 40) }}
                </p>
                    <a href="{{ route('articles', ['rythme_id' => optional($article->rythme)->id]) }}" class="lien-badge">
                        <x-caracteristique-badge :article="$article" key="rythme.texte"/>
                    </a>

                    <a href="{{ route('articles', ['accessibilite_id' => optional($article->accessibilite)->id]) }}" class="lien-badge">
                        <x-caracteristique-badge :article="$article" key="accessibilite.texte"/>
                    </a>

                    <a href="{{ route('articles', ['conclusion_id' => optional($article->conclusion)->id]) }}" class="lien-badge">
                        <x-caracteristique-badge :article="$article" key="conclusion.texte"/>
                    </a>

                {{-- Rythme et Accessibilité --}}
                <small style="display:block; margin-top:5px; font-size:10px;">
                    {{ $article->rythme->nom ?? '' }} | {{ $article->accessibilite->nom ?? '' }}
                </small>
            </div>

            @if(isset($article))
                <a href="{{ route('article.show', ['article' => $article->id]) }}" class="bouton-article">
                    <i class="bx bx-right-arrow-alt icone-fleche"></i>
                </a>
            @elseif(isset($linkUrl) && isset($linkText))
                <a href="{{ $linkUrl }}" class="bouton-article bouton-bleu">
                    {{ $linkText }}
                </a>
            @endif
        </div>
    </div>
</div>
