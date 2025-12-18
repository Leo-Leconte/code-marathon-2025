<x-layout.app title="Résultats de recherche pour '{{ $query }}'">

@section('contenu')
<div class="page-recherche">

    <h1 class="titre-recherche">
        Résultats pour : <span>“{{ $query }}”</span>
    </h1>

    <p class="nb-resultats">
        {{ $users->count() + $articles->count() }} résultats trouvés
    </p>

    {{-- Filtres (maquette) --}}
    <div class="filtres-recherche">
        <button class="filtre actif" type="button">Tout</button>
        <button class="filtre" type="button">Artistes et utilisateurs ({{ $users->count() }})</button>
        <button class="filtre" type="button">Articles ({{ $articles->count() }})</button>
    </div>

    {{-- ================= UTILISATEURS TROUVÉS ================= --}}
    <div class="bloc-recherche">
        <h2 class="titre-section-recherche">
            {{ $users->count() }} utilisateur{{ $users->count() > 1 ? 's' : '' }} trouvé{{ $users->count() > 1 ? 's' : '' }}
        </h2>

        @if($users->isEmpty())
            <p class="texte-vide">Aucun utilisateur trouvé.</p>
        @else
            <div class="grille-users">
                @foreach($users as $user)
                    <a class="carte-user" href="{{ route('user.show', $user->id) }}">
                        <div class="user-gauche">
                            {{-- Avatar : si tu n’as pas encore d’avatar en BDD, on met l’image par défaut --}}
                            <img class="user-avatar" src="{{ Vite::asset('resources/images/no-profile-picture.png') }}" alt="Avatar">
                            <div class="user-texte">
                                <div class="user-nom">{{ $user->name }}</div>
                                <div class="user-role">Rédacteur</div>
                            </div>
                        </div>

                        <span class="btn-voir-profil">Voir le profil</span>
                    </a>
                @endforeach
            </div>
        @endif
    </div>


    {{-- ================= ARTICLES TROUVÉS ================= --}}
    <div class="bloc-recherche">
        <h2 class="titre-section-recherche">
            {{ $articles->count() }} article{{ $articles->count() > 1 ? 's' : '' }} trouvé{{ $articles->count() > 1 ? 's' : '' }}
        </h2>

        @if($articles->isEmpty())
            <p class="texte-vide">Aucun article trouvé.</p>
        @else
            {{-- Tu peux soit réutiliser ta grille/cards d’accueil, soit faire une grille dédiée --}}
            <div class="grille-articles-recherche">
                @foreach($articles as $article)
                    <a class="carte-article-recherche" href="{{ route('article.show', $article->id) }}">
                        <div class="img-article-recherche">
                            <img
                                src="{{ $article->image ? asset($article->image) : Vite::asset('resources/images/banner.jpg') }}"
                                alt="{{ $article->titre }}"
                            >
                        </div>

                        <div class="txt-article-recherche">
                            <div class="titre-article-recherche">{{ $article->titre }}</div>
                            <div class="resume-article-recherche">{{ Str::limit($article->resume, 90) }}</div>
                        </div>

                        <div class="fleche-article-recherche">
                            <i class='bx bx-chevron-right'></i>
                        </div>
                    </a>
                @endforeach
            </div>
        @endif
    </div>

</div>
@endsection

</x-layout.app>
