<x-layout.app title="Liste des articles">
    @section('contenu')
        <a href="{{ route('articles.create') }}">Créer un article</a>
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
