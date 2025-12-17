<x-layout.app title="Accueil">
    @section('contenu')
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