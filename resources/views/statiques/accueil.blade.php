<x-layout.app title="Accueil">
    @section('contenu')

        {{-- Le bouton pour ajouter un article --}}
        <a href="{{ route('articles.create') }}">Créer un nouvel article</a>

        <hr>

        <h2>Découvrir les articles</h2>

        @forelse($articles as $article)
            <x-card-article :article="$article" />
        @empty
            <p>Aucun article disponible pour le moment.</p>
        @endforelse

    @endsection
</x-layout.app>