<x-layout.app title="Accueil">
    @section('contenu')

        <div>
        <h2> Découvrir un article aléatoire </h2>
        </div>

        <div>
        @forelse($articles as $article)
            <x-card-article :article="$article" />
        @empty
            <p>Aucun article disponible pour le moment.</p>
        @endforelse
        <div>

    @endsection
</x-layout.app>
