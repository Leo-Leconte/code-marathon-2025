<x-layout.app title="Contactez-nous">

@section('contenu')

<div class="page-contact">
    <h1 class="titre-contact">Nous contacter</h1>

<<<<<<< HEAD
    @if(session('success'))
        <div style="background-color:#10b981;color:white;padding:15px;border-radius:8px;margin:0 auto 20px auto;text-align:center;font-weight:bold;max-width:1040px;">
            {{ session('success') }}
=======
    <div class="page-contact-container">

        <h1 class="titre-contact">Contactez-nous</h1>

        <div class="form-card">
            <p class="intro-text">
                Une question ? Une suggestion ? N'hésitez pas à nous écrire via ce formulaire.
            </p>
            @if(session('success'))
                <div style="background-color: #10b981; color: white; padding: 15px; border-radius: 8px; margin-bottom: 20px; text-align: center; font-weight: bold;">
                    {{ session('success') }}
                </div>
            @endif
            <form action="#" method="POST">
                @csrf

                {{-- Sujet (déroulant) --}}
                <div class="form-group">
                    <label for="sujet" class="form-label">Sujet</label>
                    <select id="sujet" name="sujet" class="form-input" required>
                        <option value="" disabled selected>Choisissez un sujet</option>
                        <option value="suggestion" {{ old('sujet') == 'suggestion' ? 'selected' : '' }}>Suggestion</option>
                        <option value="bug" {{ old('sujet') == 'bug' ? 'selected' : '' }}>Signaler un bug</option>
                        <option value="partenariat" {{ old('sujet') == 'partenariat' ? 'selected' : '' }}>Partenariat</option>
                        <option value="autre" {{ old('sujet') == 'autre' ? 'selected' : '' }}>Autre</option>
                    </select>
                </div>

                {{-- Prénom / Nom --}}
                <div>
                    <div>
                        <label for="prenom" class="form-label">Prénom</label>
                        <input type="text" id="prenom" name="prenom" class="form-input"
                               placeholder="Votre prénom" value="{{ old('prenom') }}" required>
                    </div>

                    <div>
                        <label for="nom" class="form-label">Nom</label>
                        <input type="text" id="nom" name="nom" class="form-input"
                               placeholder="Votre nom" value="{{ old('nom') }}" required>
                    </div>
                </div>

                {{-- Email --}}
                <div class="form-group">
                    <label for="email" class="form-label">Votre Email</label>
                    <input type="email" id="email" name="email" class="form-input"
                           placeholder="exemple@email.com" value="{{ old('email') }}" required>
                </div>

                {{-- Message --}}
                <div class="form-group">
                    <label for="message" class="form-label">Votre Message</label>
                    <textarea id="message" name="message" rows="5" class="form-textarea"
                              placeholder="Écrivez votre message ici..." required>{{ old('message') }}</textarea>
                </div>

                {{-- Bouton --}}
                <button type="submit" class="btn-submit">
                    Envoyer le message
                </button>
            </form>
>>>>>>> 9adc005ab1598c6ee397348b1a073f62a830bec8
        </div>
    @endif

    <div class="grille-contact">

        <form class="carte-contact" action="{{ route('contact') }}" method="POST">
            @csrf

            <label class="label-champ" for="nom">Nom</label>
            <div class="champ-icone">
                <input id="nom" type="text" name="nom" placeholder="Votre nom" required>
            </div>

            <label class="label-champ" for="email">Adresse email</label>
            <div class="champ-icone">
                <input id="email" type="email" name="email" placeholder="example@gmail.com" required>
            </div>

            <label class="label-champ" for="sujet">Votre message</label>
            <div class="champ-icone">
                <select id="sujet" name="sujet" required>
                    <option value="" selected disabled>Sujet</option>
                    <option value="collaboration">Collaboration / Interview</option>
                    <option value="bug">Bug / Problème technique</option>
                    <option value="suggestion">Suggestion</option>
                    <option value="autre">Autre</option>
                </select>
                <i class="bx bx-chevron-down fleche-select"></i>
            </div>

            <textarea class="champ-grand" name="message" placeholder="Votre message" required></textarea>

            <button type="submit" class="bouton-principal">Envoyer</button>
        </form>

        <div class="carte-contact">
            <div class="bloc-infos">
                <div class="ligne-info">
                    <span class="icone-info"><i class="bx bx-user"></i></span>
                    <span class="texte-info">example@gmail.com</span>
                </div>

                <div class="ligne-info">
                    <span class="icone-info"><i class="bx bxl-facebook"></i></span>
                    <span class="texte-info">@motown.avenue</span>
                </div>

                <div class="ligne-info">
                    <span class="icone-info"><i class="bx bxl-instagram"></i></span>
                    <span class="texte-info">@motown.avenue</span>
                </div>
            </div>

            <p class="description-contact">
                Artiste, label ou passionné ?<br>
                Contactez-nous pour toute collaboration ou interview. L'équipe Motown Avenue est à votre écoute.<br>
                Un problème/bug ? Signalez-nous tout problème technique via ce formulaire pour une intervention rapide.
            </p>
        </div>

    </div>
<<<<<<< HEAD
</div>

@endsection
=======
@endsection
</x-layout.app>
>>>>>>> 9adc005ab1598c6ee397348b1a073f62a830bec8
