<x-layout.app title="Accueil">
    @section('contenu')

        {{-- BANNIÈRE ACCUEIL --}}
        <section class="banniere-accueil">

        </section>

        <main class="page-accueil">
            <h2 class="titre-section">Articles Populaires</h2>

            <div class="etiquette-section">
                Les articles les plus likés !
            </div>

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
