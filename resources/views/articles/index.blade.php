<x-layout.app title="Liste des articles">
    @section('contenu')

        <main class="page-accueil">

<a href="{{ route('articles.create') }}" class="bouton-ajout-article">
    Ajouter un article
</a>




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
