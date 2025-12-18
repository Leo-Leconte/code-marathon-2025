<x-layout.app title="Connexion">
@section('contenu')

<div class="page-connexion">

    <h1 class="titre-connexion">Connexion</h1>

    <form class="carte-connexion" action="{{ route('login') }}" method="post">
        @csrf

        <label class="label-champ">Votre email</label>
        <div class="champ-icone">
            <input type="email" name="email" required placeholder="example@gmail.com">
        </div>

        <a href="{{ route('register') }}" class="lien-secondaire">
            Créez votre compte
        </a>

        <label class="label-champ">Votre mot de passe</label>
        <div class="champ-icone">
            <input type="password" name="password" required placeholder="Mot de passe">
        </div>

        <a href="#" class="lien-secondaire">
            Mot de passe oublié ?
        </a>

        <button type="submit" class="bouton-principal">
            Se connecter
        </button>
    </form>
</div>

@endsection
</x-layout.app>