<x-layout.app title="Rédacteurs">
    @section('contenu')
        <div>
            <h1>Nos rédacteurs</h1>
            <p>Découvrez tous les rédacteurs de notre plateforme.</p>

            <div>
                @forelse($users as $user)
                    <x-card-redacteur :user="$user" />
                @empty
                    <p>Aucun rédacteur trouvé pour le moment.</p>
                @endforelse
            </div>
        </div>
    @endsection
</x-layout.app>