<x-layout.app title="Contactez-nous">

@section('contenu')

<div class="page-contact">
    <h1 class="titre-contact">Nous contacter</h1>
    <div class="page-contact-container">

        <div class="form-card">
            @if(session('success'))
                <div style="background-color: #10b981; color: white; padding: 15px; border-radius: 8px; margin-bottom: 20px; text-align: center; font-weight: bold;">
                    {{ session('success') }}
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
</div>

@endsection
</x-layout.app>
