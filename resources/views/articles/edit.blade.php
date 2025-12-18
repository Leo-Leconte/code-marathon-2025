<x-layout.app title="Modification en cours">
@section('contenu')
    <h1>Modifier l'article</h1>

    <form action="{{ route('articles.update', ['article' => $article->id]) }}" method="POST" enctype="multipart/form-data">
        @csrf
        @method('PUT')

        <div>
            <p>Titre :</p>
            <input type="text" name="titre" value="{{ $article->titre }}" required>
        </div>

        <div>
            <p>Résumé :</p>
            <textarea name="resume" required>{{ $article->resume }}</textarea>
        </div>

        <div>
            <p>Texte :</p>
            <textarea name="texte" required>{{ $article->texte }}</textarea>
        </div>

        <div>
            <p>Image :</p>
            @php
                $urlImg = $article->image;
                if ($urlImg && !str_starts_with($urlImg, 'http') && !str_starts_with($urlImg, '/')) {
                    $urlImg = asset('storage/' . $urlImg);
                } elseif ($urlImg && str_starts_with($urlImg, '/')) {
                    $urlImg = asset($urlImg);
                }
            @endphp

            @if($urlImg)
                <img src="{{ $urlImg }}" alt="Aperçu">
            @endif
            <input type="file" name="image" accept="image/*">
        </div>

        <div>
            <p>Média :</p>
            @if($article->media)
                <small style="display:block; margin-bottom:5px;">Fichier : {{ basename($article->media) }}</small>
            @endif
            <input type="file" name="media" accept="audio/*">
        </div>













        <div>
            <p>Rythme :</p>
            <select name="rythme_id" required>
                @foreach($rythmes as $rythme)
                    <option value="{{ $rythme->id }}" {{ $article->rythme_id == $rythme->id ? 'selected' : '' }}>
                        {{ $rythme->nom }}
                    </option>
                @endforeach
            </select>
        </div>

        <div>
            <p>Accessibilité :</p>
            <select name="accessibilite_id" required>
                @foreach($accessibilites as $acc)
                    <option value="{{ $acc->id }}" {{ $article->accessibilite_id == $acc->id ? 'selected' : '' }}>
                        {{ $acc->nom }}
                    </option>
                @endforeach
            </select>
        </div>

        <div>
            <p>Conclusion :</p>
            <select name="conclusion_id" required>
                @foreach($conclusions as $concl)
                    <option value="{{ $concl->id }}" {{ $article->conclusion_id == $concl->id ? 'selected' : '' }}>
                        {{ $concl->nom }}
                    </option>
                @endforeach
            </select>
        </div>

        <p>
            <input type="checkbox" name="en_ligne" value="1" {{ $article->en_ligne ? 'checked' : '' }}>
            Activer (en ligne)
        </p>

        <div>
            <button type="submit">Enregistrer les modifications</button>
        </div>
    </form>
@endsection
    </x-layout.app>