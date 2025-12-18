<x-layout.app title="Rédacteurs">
    @section('contenu')
        <main class="page-redacteurs">

            <header class="entete-redacteurs">
                <h1 class="titre-redacteurs">Nos rédacteurs</h1>
                <p class="sous-texte-redacteurs">
                    Découvrez tous les rédacteurs de notre plateforme.
                </p>

            </header>

            <section class="grille-redacteurs">
                @forelse($users as $user)
                    <x-card-redacteur :user="$user" />
                @empty
                    <p class="texte-vide">Aucun rédacteur trouvé pour le moment.</p>
                @endforelse
            </section>

        </main>
    @endsection
</x-layout.app>
