<x-layout.app title="Accueil">
    @section('contenu')

        <section class="banniere-accueil">
            <div class="video-container">
                <iframe
                        src="https://www.youtube-nocookie.com/embed/uSiHqxgE2d0?autoplay=1&mute=1&loop=1&playlist=uSiHqxgE2d0&controls=0&modestbranding=1&rel=0&iv_load_policy=3"
                        frameborder="0"
                        allow="autoplay; encrypted-media"
                        allowfullscreen>
                </iframe>
            </div>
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
                position: relative;
                width: 100%;
                height: 65vh;
                overflow: hidden;
                margin-bottom: 2rem;
                background: black;
            }

            .video-container {
                position: absolute;
                top: 0;
                left: 0;
                width: 100%;
                height: 100%;
                z-index: 0;
                pointer-events: none;
            }

            .video-container iframe {
                width: 100vw;
                height: 56.25vw;
                min-height: 100%;
                min-width: 177.77vh;
                position: absolute;
                top: 50%;
                left: 50%;
                transform: translate(-50%, -50%);
            }
        </style>
    @endsection
</x-layout.app>
