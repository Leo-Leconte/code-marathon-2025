<x-layout.app title="Créer un article">

@section('contenu')
    <div class="page-create-article">
        <h1 class="titre-create">
            <i class='bx bx-edit'></i>
            Nouvel article
        </h1>

    @if ($errors->any())
        <div>
            <ul>
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    {{-- Formulaire  --}}
    <form action="{{ route('articles.store') }}" method="POST" enctype="multipart/form-data">
        @csrf

            <div class="create-grille">
                {{-- Colonne gauche --}}
                <div class="create-gauche">
                    <div class="bloc-champ">
                        <label class="label-create" for="titre">
                            <i class='bx bx-text'></i>
                            Titre de l'article
                        </label>
                        <input class="input-create" type="text" id="titre" name="titre" placeholder="Titre de l'article" required>
                    </div>

                    <div class="bloc-champ">
                        <label class="label-create" for="resume">
                            <i class='bx bx-align-left'></i>
                            Résumé
                        </label>
                        <input class="input-create" type="text" id="resume" name="resume" placeholder="Résumé" required>
                    </div>

                    <div class="bloc-champ">
                        <label class="label-create" for="texte">
                            <i class='bx bx-notepad'></i>
                            Texte de l'article
                        </label>
                        <textarea class="textarea-create" id="texte" name="texte" placeholder="Texte de l'article" required></textarea>
                    </div>

                    <div class="create-boutons">
                        <button class="btn-create" type="submit">
                            <i class='bx bx-save'></i>
                            Créer l'album
                        </button>

                        <a class="btn-annuler" href="{{ route('accueil') }}">
                            <i class='bx bx-x'></i>
                            Annuler
                        </a>
                    </div>
                </div>

                {{-- Colonne droite --}}
                <div class="create-droite">
                    <div class="bloc-upload">
                        <label class="upload-box" for="image">
                            <div class="upload-icone">
                                <i class='bx bx-image'></i>
                            </div>
                            <div class="upload-texte">
                                <p class="upload-titre">Glisser et déposer</p>
                                <p class="upload-sous">ou cliquer pour uploader</p>
                            </div>
                        </label>
                        <input class="input-file" type="file" id="image" name="image" accept="image/*" required>
                    </div>

                    <div class="bloc-upload">
                        <label class="upload-box upload-son" for="media">
                            <div class="upload-icone">
                                <i class='bx bx-music'></i>
                            </div>
                            <div class="upload-texte">
                                <p class="upload-titre">Média Son (MP3 / WAV)</p>
                                <p class="upload-sous">Glisser et déposer ou cliquer pour uploader</p>
                            </div>
                        </label>
                        <input class="input-file" type="file" id="media" name="media" accept="audio/*" required>
                    </div>

                    <div class="bloc-champ">
                        <label class="label-create" for="rythme_id">
                            <i class='bx bx-pulse'></i>
                            Rythme
                        </label>
                        <div class="select-create">
                            <select class="select-create-input" id="rythme_id" name="rythme_id" required>
                                <option value="" selected disabled>Rythme</option>
                                @foreach($rythmes as $rythme)
                                    <option value="{{ $rythme->id }}">{{ $rythme->nom }}</option>
                                @endforeach
                            </select>
                            <span class="fleche-select">
                                <i class='bx bx-chevron-down'></i>
                            </span>
                        </div>
                    </div>

                    <div class="bloc-champ">
                        <label class="label-create" for="accessibilite_id">
                            <i class='bx bx-headphone'></i>
                            Accessibilité
                        </label>
                        <div class="select-create">
                            <select class="select-create-input" id="accessibilite_id" name="accessibilite_id" required>
                                <option value="" selected disabled>Accessibilité</option>
                                @foreach($accessibilites as $acc)
                                    <option value="{{ $acc->id }}">{{ $acc->nom }}</option>
                                @endforeach
                            </select>
                            <span class="fleche-select">
                                <i class='bx bx-chevron-down'></i>
                            </span>
                        </div>
                    </div>

                    <div class="bloc-champ">
                        <label class="label-create" for="conclusion_id">
                            <i class='bx bx-check-circle'></i>
                            Conclusion
                        </label>
                        <div class="select-create">
                            <select class="select-create-input" id="conclusion_id" name="conclusion_id" required>
                                <option value="" selected disabled>Conclusion</option>
                                @foreach($conclusions as $concl)
                                    <option value="{{ $concl->id }}">{{ $concl->nom }}</option>
                                @endforeach
                            </select>
                            <span class="fleche-select">
                                <i class='bx bx-chevron-down'></i>
                            </span>
                        </div>
                    </div>

                    <label class="check-create">
                        <input type="checkbox" name="en_ligne" value="1">
                        <span>
                            <i class='bx bx-world'></i>
                            Activer (en ligne)
                        </span>
                    </label>
                </div>
            </div>
        </form>
    </div>
@endsection
</x-layout.app>