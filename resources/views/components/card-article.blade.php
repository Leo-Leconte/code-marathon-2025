@props(['article', 'title', 'imageUrl', 'linkUrl', 'linkText'])

{{-- 1. On change 'article-card' par 'carte-populaire' --}}
<div class="carte-populaire" data-article-id="{{ $article->id ?? '' }}">

    {{-- Je garde ta div intermédiaire --}}
    <div style="display: flex; flex-direction: column; height: 100%;">

        {{-- 2. On ajoute la classe 'image-article' sur les balises img --}}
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

        {{-- 3. On ajoute 'bas-carte' ici --}}
        <div class="bas-carte">

            {{-- 4. IMPORTANT : On doit grouper le H2 et le P dans 'texte-article'
                 pour qu'ils soient à gauche, et le bouton à droite --}}
            <div class="texte-article">
                <h2 style="font-size: 14px; font-weight: bold; margin:0;">
                    {{ $article->titre ?? ($title ?? 'Titre') }}
                </h2>
                <p style="margin:0; opacity: 0.8;">
                    {{ Str::limit($article->resume ?? ($slot ?? 'Résumé absent'), 40) }}
                </p>
                {{-- Tes infos Rythme et Accessibilité (discret pour pas casser le design) --}}
                <small style="display:block; margin-top:5px; font-size:10px;">
                    {{ $article->rythme->nom ?? '' }} | {{ $article->accessibilite->nom ?? '' }}
                </small>
            </div>

            {{-- 5. On ajoute les classes du bouton sur les liens --}}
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