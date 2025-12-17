<x-layout.app title="Accueil">
    @section('contenu')
        {{-- Bouton d'ajout d'articles --}}
        <div style="margin-bottom: 20px;">
            <a href="{{ route('articles.create') }}" style="color: blue; font-weight: bold;">
                Créer un nouvel article
            </a>
        </div>

        C'est le point de départ.

        @php
            $firstArticle = \App\Models\Article::first();
        @endphp

        @if($firstArticle)
            <x-card-article :article="$firstArticle" />
        @else
            <p>Aucun article disponible pour le moment.</p>
        @endif
    @endsection
</x-layout.app>