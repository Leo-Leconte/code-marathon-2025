<x-layout.app title="Liste des articles">
    @section('contenu')
        @auth
            <a href="{{ route('articles.create') }}">Créer un article</a>
        @endauth

            <h1>Liste des articles</h1>
    <div>
        @forelse($articles as $article)
            <x-card-article :article="$article" />
        @empty
            <p>Aucun article disponible pour le moment.</p>
        @endforelse
    </div>
    @endsection
</x-layout.app>
