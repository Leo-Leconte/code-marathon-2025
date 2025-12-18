<x-layout.app title="Inscription">

@section('contenu')

<div class="page-inscription">

    <h1 class="titre-inscription">Créer un compte</h1>

    <form class="grille-inscription" action="{{ route('register') }}" method="post">
        @csrf

        <div class="carte-inscription">
            <label class="label-champ">Nom d’utilisateur</label>
            <div class="champ-icone">
                <input type="text" name="name" required placeholder="John">
            </div>

            <label class="label-champ">Nom de famille</label>
            <div class="champ-icone">
                <input type="text" name="lastname" placeholder="Doe">
            </div>

            <label class="label-champ">Date de naissance</label>
            <div class="champ-icone">
                <input type="text" name="birthdate" placeholder="xx/xx/xxxx">
            </div>
        </div>

        <div class="carte-inscription">
            <label class="label-champ">Votre email</label>
            <div class="champ-icone">
                <input type="email" name="email" required placeholder="example@gmail.com">
            </div>

            <label class="label-champ">Créer votre mot de passe</label>
            <div class="champ-icone">
                <input type="password" name="password" required placeholder="Mot de passe">
            </div>

            <label class="label-champ">Confirmer votre mot de passe</label>
            <div class="champ-icone">
                <input type="password" name="password_confirmation" required placeholder="Confirmer">
            </div>

            <div class="bloc-lien">
                <a class="lien-secondaire" href="{{ route('login') }}">J’ai déjà un compte.</a>
            </div>

            <button type="submit" class="bouton-principal">Valider l’inscription</button>
        </div>
    </form>

</div>

@endsection
</x-layout.app>