<x-layout.app title="Liste des articles">
    @section('contenu')
        <main class="page-accueil">

            <div>
                <h1 class="titre-section">Liste des articles</h1>

            </div>

            {{-- bouton ajout article (au-dessus de la barre de filtres) --}}
            @auth
                <a href="{{ route('articles.create') }}" class="bouton-ajout-article">
                    Ajoute ton propre article !
                </a>
            @endauth

            {{-- FORMULAIRE DE FILTRES --}}
            <form method="GET" action="{{ route('articles') }}" class="barre-filtres">

                <select name="rythme_id">
                    <option value="">-- Rythme --</option>
                    @foreach($rythmes as $r)
                        <option value="{{ $r->id }}" {{ request('rythme_id') == $r->id ? 'selected' : '' }}>
                            {{ $r->texte ?? $r->nom }}
                        </option>
                    @endforeach
                </select>

                <select name="accessibilite_id">
                    <option value="">-- Accessibilité --</option>
                    @foreach($accessibilites as $a)
                        <option value="{{ $a->id }}" {{ request('accessibilite_id') == $a->id ? 'selected' : '' }}>
                            {{ $a->texte ?? $a->nom }}
                        </option>
                    @endforeach
                </select>

                <select name="conclusion_id">
                    <option value="">-- Conclusion --</option>
                    @foreach($conclusions as $c)
                        <option value="{{ $c->id }}" {{ request('conclusion_id') == $c->id ? 'selected' : '' }}>
                            {{ $c->texte ?? $c->nom }}
                        </option>
                    @endforeach
                </select>

                <select name="sort">
                    <option value="recent" {{ request('sort') == 'recent' ? 'selected' : '' }}>Plus récents</option>
                    <option value="alpha_asc" {{ request('sort') == 'alpha_asc' ? 'selected' : '' }}>A-Z</option>
                    <option value="alpha_desc" {{ request('sort') == 'alpha_desc' ? 'selected' : '' }}>Z-A</option>
                </select>

                <button type="submit">Filtrer</button>
                <a href="{{ route('articles') }}">Réinitialiser</a>
            </form>

            {{-- LA GRILLE D'ARTICLES --}}
            <div class="grille-articles">
                @forelse($articles as $article)
                    <x-card-article :article="$article" />
                @empty
                    <p>Aucun article disponible pour le moment.</p>
                @endforelse
            </div>

            {{-- Pagination --}}
            <div class="pagination-wrapper">
                @if(method_exists($articles, 'links'))
                    <style>
                        .pagination-wrapper nav svg {
                            width: 1.2em;
                            height: 1.2em;
                            vertical-align: middle;
                        }
                    </style>
                    {{ $articles->links() }}
                @endif
            </div>
        </main>
    @endsection
</x-layout.app>
