<x-layout.app title="Contactez-nous">

@section('contenu')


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
        </div>
    </div>
@endsection
</x-layout.app>