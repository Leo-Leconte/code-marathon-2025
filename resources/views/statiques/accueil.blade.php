<x-layout.app title="Accueil">
    @section('contenu')

        <a href="{{ route('articles.create') }}">Créer un nouvel article</a>

        <div>
            <h2>Découvrir un article aléatoire</h2>
        </div>

        <main class="page-accueil">
            <h2 class="titre-section">Articles Populaires</h2>

            <section class="grille-articles">
                @forelse($articles as $article)
                    <x-card-article :article="$article" />
                @empty
                    <p>Aucun article disponible pour le moment.</p>
                @endforelse
            </section>
        </main>

    @endsection
</x-layout.app>
