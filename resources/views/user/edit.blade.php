@extends('components.layout.app')

@section('contenu')
    <div class="page-edit-profil">

        <h1 class="titre-edit-profil">Modifier mon profil</h1>

        <div class="edit-profil-grille">
            <div class="edit-profil-col">
                <div class="bloc-edit-profil">
                    <h2 class="titre-bloc-edit">Informations</h2>

                    <form action="{{ route('user.update', $user->id) }}" method="POST" class="form-edit-profil">
                        @csrf
                        @method('PUT')

                        <div class="edit-champ">
                            <label class="edit-label">Nom</label>
                            <input type="text" name="name" value="{{ old('name', $user->name) }}" class="edit-input">
                        </div>

                        <div class="edit-champ">
                            <label class="edit-label">Email</label>
                            <input type="email" name="email" value="{{ old('email', $user->email) }}" class="edit-input">
                        </div>

                        <button type="submit" class="btn-edit-profil">
                            Enregistrer les modifications
                        </button>
                    </form>
                </div>
            </div>

            <div class="edit-profil-col">
                <div class="bloc-edit-profil bloc-danger">
                    <h2 class="titre-bloc-edit titre-danger">Zone de danger</h2>

                    <p class="texte-danger">
                        Attention : la suppression de votre compte est définitive.
                    </p>

                    <form action="{{ route('user.destroy', $user->id) }}" method="POST"
                          onsubmit="return confirm('Êtes-vous sûr de vouloir supprimer votre compte définitivement ?');">
                        @csrf
                        @method('DELETE')

                        <button type="submit" class="btn-supprimer-compte">
                            Supprimer mon compte
                        </button>
                    </form>
                </div>
            </div>
        </div>

    </div>
@endsection
