@extends('components.layout.app')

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

        {{-- MENUS DÉROULANTS (Récupérés de la BDD) --}}
        <div style="display: grid; grid-template-columns: 1fr 1fr 1fr; gap: 15px;">

            {{-- Rythme --}}
            <div class="form-group">
                <label class="form-label">Rythme</label>
                <select name="rythme_id" class="form-select" required>
                    <option value="">Choisir...</option>
                    @foreach($rythmes as $rythme)
                        <option value="{{ $rythme->id }}">{{ $rythme->nom }}</option>
                    @endforeach
                </select>
            </div>

            {{-- Accessibilité --}}
            <div class="form-group">
                <label class="form-label">Accessibilité</label>
                <select name="accessibilite_id" class="form-select" required>
                    <option value="">Choisir...</option>
                    @foreach($accessibilites as $acc)
                        <option value="{{ $acc->id }}">{{ $acc->nom }}</option>
                    @endforeach
                </select>
            </div>

            {{-- Conclusion --}}
            <div class="form-group">
                <label class="form-label">Conclusion</label>
                <select name="conclusion_id" class="form-select" required>
                    <option value="">Choisir...</option>
                    @foreach($conclusions as $concl)
                        <option value="{{ $concl->id }}">{{ $concl->nom }}</option>
                    @endforeach
                </select>
            </div>
        </div>

        <p><input type="checkbox" name="en_ligne" value="1"> Activer (en ligne)</p>

        <button type="submit">Enregistrer</button>
    </form>
@endsection