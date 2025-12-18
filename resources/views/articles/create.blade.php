<x-layout.app title="Créer un article">

@section('contenu')
    <h1>Nouvel article</h1>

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

        <p>Titre : <input type="text" name="titre" required></p>

        <p>Résumé : <br>
            <textarea name="resume" required></textarea></p>

        <p>Texte : <br>
            <textarea name="texte" required></textarea></p>

        <p>Image : <input type="file" name="image" required></p>

        <p>Son (Média) : <input type="file" name="media" required></p>

        <p>Rythme :
            <select name="rythme_id" required>
                @foreach($rythmes as $rythme)
                    <option value="{{ $rythme->id }}">{{ $rythme->nom }}</option>
                @endforeach
            </select>
        </p>

        <p>Accessibilité :
            <select name="accessibilite_id" required>
                @foreach($accessibilites as $acc)
                    <option value="{{ $acc->id }}">{{ $acc->nom }}</option>
                @endforeach
            </select>
        </p>

        <p>Conclusion :
            <select name="conclusion_id" required>
                @foreach($conclusions as $concl)
                    <option value="{{ $concl->id }}">{{ $concl->nom }}</option>
                @endforeach
            </select>
        </p>

        <p><input type="checkbox" name="en_ligne" value="1"> Activer (en ligne)</p>

        <button type="submit">Enregistrer</button>
    </form>
@endsection
</x-layout.app>