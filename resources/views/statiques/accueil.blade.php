<x-layout.app title="Accueil">
    @section('contenu')

        {{-- BANNIÈRE ACCUEIL --}}
        <section class="banniere-accueil">

        </section>

        <main class="page-accueil">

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

        <style>
            .banniere-accueil {
                background-image: url('{{Vite::asset('resources/images/banner.jpg')}}');
            }
        </style>
    @endsection
</x-layout.app>
