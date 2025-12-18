<x-layout.app title="Liste des articles">
    @section('contenu')

        {{-- CSS pour la Grille et les Filtres --}}
        <style>
            .grille-articles {
                display: grid;
                grid-template-columns: repeat(auto-fill, minmax(300px, 1fr));
                gap: 20px;
                margin-top: 20px;
            }
            .barre-filtres {
                background: #fff;
                padding: 15px;
                border-radius: 8px;
                margin-bottom: 30px;
                display: flex;
                flex-wrap: wrap;
                gap: 10px;
                align-items: center;
                border: 1px solid #eee;
            }
            .barre-filtres select, .barre-filtres button, .barre-filtres a {
                padding: 8px;
                border: 1px solid #ddd;
                border-radius: 4px;
            }
            .bouton-creer {
                background-color: #4f46e5;
                color: white;
                padding: 10px 15px;
                text-decoration: none;
                border-radius: 5px;
                float: right;
            }
        </style>

        <main class="page-accueil">

            <div style="overflow: hidden; margin-bottom: 20px;">
                <h1 style="float: left; margin: 0;">Liste des articles</h1>

                @auth
                    <a href="{{ route('articles.create') }}" class="bouton-creer">
                        Créer un article
                    </a>
                @endauth
            </div>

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

                <select name="sort" style="border-left: 3px solid #4f46e5;">
                    <option value="recent" {{ request('sort') == 'recent' ? 'selected' : '' }}>Plus récents</option>
                    <option value="alpha_asc" {{ request('sort') == 'alpha_asc' ? 'selected' : '' }}>A-Z</option>
                    <option value="alpha_desc" {{ request('sort') == 'alpha_desc' ? 'selected' : '' }}>Z-A</option>
                </select>

                <button type="submit" style="background-color: #333; color: #fff; cursor: pointer;">Filtrer</button>
                <a href="{{ route('articles') }}" style="text-decoration: none; color: #666;">Réinitialiser</a>
            </form>

            {{-- LA GRILLE D'ARTICLES --}}
            <div class="grille-articles">
                @forelse($articles as $article)
                    {{-- C'est ici qu'on appelle le composant carte --}}
                    <x-card-article :article="$article" />
                @empty
                    <p>Aucun article disponible pour le moment.</p>
                @endforelse
            </div>

            {{-- Pagination --}}
            <div style="margin-top: 30px;">
                @if(method_exists($articles, 'links'))
                    {{ $articles->links() }}
                @endif
            </div>

        </main>
    @endsection
</x-layout.app>