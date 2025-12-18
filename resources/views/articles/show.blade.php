<x-layout.app :title="$article->titre ?? 'Article'">
    @section('contenu')
        <article class="page-article">
            @if(!empty($article->image))
                <div class="banniere-article">
                    {{-- Utilisation de ta logique de chemin pour la bannière --}}
                    <img src="{{ str_starts_with($article->image, '/') ? asset($article->image) : asset('storage/' . $article->image) }}" alt="Bannière">
                </div>
            @endif

            <div class="contenu-article">
                <div class="col-gauche">
                    {{-- Modification & suppression --}}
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
                {{ $article->nb_vues }} vue{{ $article->nb_vues > 1 ? 's' : '' }}
            </p>

            {{-- Lecteur Audio --}}
            @if(!empty($article->media))
                <div>
                    @php
                        if (str_starts_with($article->media, 'http')) {
                            $urlAudio = $article->media;
                        } elseif (str_starts_with($article->media, '/')) {
                            $urlAudio = asset($article->media);
                        } else {
                            $urlAudio = asset('storage/' . $article->media);
                        }
                    @endphp
                    <p><strong>Audio :</strong></p>
                    <audio controls>
                        <source src="{{ $urlAudio }}" type="audio/mpeg">
                        Votre navigateur ne supporte pas l'élément audio.
                    </audio>
                </div>
            @endif

            {{-- Résumé avec Markdown --}}
            <div class="article-resume" style="margin-top: 20px;">
                <strong>Résumé :</strong>
                @markdown($article->resume ?? '')
            </div>

            {{-- Corps de l'article avec Markdown --}}
            <div class="article-body" style="margin-top: 20px;">
                @markdown($article->texte ?? '')
            </div>

            {{-- Caractéristiques --}}
            <div class="caracteristiques" style="margin-top: 30px; border-top: 1px solid #eee; pt-4">
                <p><strong>Rythme :</strong></p>
                <a href="{{ route('articles', ['rythme_id' => optional($article->rythme)->id]) }}">
                    <x-caracteristique-badge :article="$article" key="rythme.nom"/>
                </a>

                <p><strong>Accessibilité :</strong></p>
                <a href="{{ route('articles', ['accessibilite_id' => optional($article->accessibilite)->id]) }}">
                    <x-caracteristique-badge :article="$article" key="accessibilite.nom"/>
                </a>

                <p><strong>Conclusion :</strong></p>
                <a href="{{ route('articles', ['conclusion_id' => optional($article->conclusion)->id]) }}">
                    <x-caracteristique-badge :article="$article" key="conclusion.nom"/>
                </a>
            </div>

            <p style="margin-top: 20px;">Publié le {{ optional($article->created_at)->format('d/m/Y') ?? 'date inconnue' }}</p>

            <p>
                <a href="{{ route('accueil') }}">← Retour à l'accueil</a>
            </p>
        </article>

        <x-card-like-button :article="$article" />

        <section class="commentaires-section" style="margin-top: 50px;">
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

        <section class="add-comment" style="margin-top: 30px;">
            <h3>Ajouter un commentaire</h3>
            <form action="{{ route('articles.commentaires.store', $article) }}" method="POST">
                @csrf
                <textarea
                        name="contenu"
                        rows="4"
                        required
                        placeholder="Écrivez votre commentaire (Markdown supporté)..."
                        style="width: 100%; border: 1px solid #ccc; padding: 10px;"
                ></textarea>
                <br>
                <button type="submit" style="margin-top: 10px; padding: 10px 20px; background-color: #3490dc; color: white; border: none; border-radius: 4px; cursor: pointer;">
                    Publier
                </button>
            </form>
        </section>
    @endsection
</x-layout.app>