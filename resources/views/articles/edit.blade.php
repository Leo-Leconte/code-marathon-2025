<x-layout.app title="Modifier l'article">
@section('contenu')
    <div class="page-create-article">
        <h1 class="titre-create">Modifier "{{ $article->titre }}"</h1>

        <form class="form-create" action="{{ route('articles.update', ['article' => $article->id]) }}" method="POST" enctype="multipart/form-data">
            @csrf
            @method('PUT')

            <div class="create-grille">

                <div class="create-gauche">

                    <div class="bloc-champ">
                        <p class="label-create">Titre de l'article :</p>
                        <input class="input-create" type="text" name="titre" value="{{ $article->titre }}" required>
                    </div>

                    <div class="bloc-champ">
                        <p class="label-create">Résumé :</p>
                        <input class="input-create" type="text" name="resume" value="{{ $article->resume }}" required>
                    </div>

                    <div class="bloc-champ">
                        <p class="label-create">Texte de l'article :</p>
                        <textarea class="textarea-create" name="texte" required>{{ $article->texte }}</textarea>
                    </div>

                    <div class="create-boutons">
                        <button class="btn-create" type="submit">Enregistrer</button>
                        <a class="btn-annuler" href="{{ route('article.show', ['article' => $article->id]) }}">Annuler</a>
                    </div>

                </div>

                <div class="create-droite">

                    <div class="bloc-upload">
                        <p class="label-create">Photo d'accroche :</p>

                        <label class="upload-box" for="image">
                            <span class="upload-icone">
                                <i class='bx bx-image'></i>
                            </span>
                            <span class="upload-texte">
                                <span class="upload-titre">Glisser et déposer</span>
                                <span class="upload-sous">ou cliquer pour uploader</span>
                            </span>
                        </label>

                        <input class="input-file" type="file" id="image" name="image" accept="image/*">
                    </div>

                    <div class="bloc-upload">
                        <p class="label-create">Média Son (MP3/WAV)</p>

                        <label class="upload-box upload-son" for="media">
                            <span class="upload-icone">
                                <i class='bx bx-music'></i>
                            </span>
                            <span class="upload-texte">
                                <span class="upload-titre">Glisser et déposer</span>
                                <span class="upload-sous">ou cliquer pour uploader</span>
                            </span>
                        </label>

                        <input class="input-file" type="file" id="media" name="media" accept="audio/*">
                    </div>

                    {{-- Aperçu Image --}}
                    @php
                        $urlImg = $article->image;
                        if ($urlImg && !str_starts_with($urlImg, 'http') && !str_starts_with($urlImg, '/')) {
                            $urlImg = asset('storage/' . $urlImg);
                        } elseif ($urlImg && str_starts_with($urlImg, '/')) {
                            $urlImg = asset($urlImg);
                        }
                    @endphp

                    @if($urlImg)
                        <div class="apercu-media">
                            <p class="label-create">Aperçu image actuelle :</p>
                            <img src="{{ $urlImg }}" alt="Aperçu">
                        </div>
                    @endif

                    {{-- Aperçu Média --}}
                    @if($article->media)
                        <div class="apercu-media">
                            <p class="label-create">Fichier média actuel :</p>
                            <small>{{ basename($article->media) }}</small>
                        </div>
                    @endif
                    <div class="bloc-champ">
                        <p class="label-create">Rythme :</p>
                        <div class="select-create">
                            <select class="select-create-input" name="rythme_id" required>
                                @foreach($rythmes as $rythme)
                                    <option value="{{ $rythme->id }}" {{ $article->rythme_id == $rythme->id ? 'selected' : '' }}>
                                        {{ $rythme->nom }}
                                    </option>
                                @endforeach
                            </select>
                            <div class="fleche-select"><i class='bx bx-chevron-down'></i></div>
                        </div>
                    </div>

                    <div class="bloc-champ">
                        <p class="label-create">Accessibilité :</p>
                        <div class="select-create">
                            <select class="select-create-input" name="accessibilite_id" required>
                                @foreach($accessibilites as $acc)
                                    <option value="{{ $acc->id }}" {{ $article->accessibilite_id == $acc->id ? 'selected' : '' }}>
                                        {{ $acc->nom }}
                                    </option>
                                @endforeach
                            </select>
                            <div class="fleche-select"><i class='bx bx-chevron-down'></i></div>
                        </div>
                    </div>

                    <div class="bloc-champ">
                        <p class="label-create">Conclusion :</p>
                        <div class="select-create">
                            <select class="select-create-input" name="conclusion_id" required>
                                @foreach($conclusions as $concl)
                                    <option value="{{ $concl->id }}" {{ $article->conclusion_id == $concl->id ? 'selected' : '' }}>
                                        {{ $concl->nom }}
                                    </option>
                                @endforeach
                            </select>
                            <div class="fleche-select"><i class='bx bx-chevron-down'></i></div>
                        </div>
                    </div>

                    <label class="check-create">
                        <input type="checkbox" name="en_ligne" value="1" {{ $article->en_ligne ? 'checked' : '' }}>
                        Activer (en ligne)
                    </label>

                </div>
            </div>
        </form>
    </div>
@endsection
</x-layout.app>
