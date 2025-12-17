@extends('components.layout.app')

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

                {{-- Email --}}
                <div class="form-group">
                    <label for="email" class="form-label">Votre Email</label>
                    <input type="email" id="email" name="email" class="form-input"
                           placeholder="exemple@email.com" required>
                </div>

                {{-- Sujet --}}
                <div class="form-group">
                    <label for="sujet" class="form-label">Sujet</label>
                    <input type="text" id="sujet" name="sujet" class="form-input"
                           placeholder="Le sujet de votre message" required>
                </div>

                {{-- Message --}}
                <div class="form-group">
                    <label for="message" class="form-label">Votre Message</label>
                    <textarea id="message" name="message" rows="5" class="form-textarea"
                              placeholder="Écrivez votre message ici..." required></textarea>
                </div>

                {{-- Bouton --}}
                <button type="submit" class="btn-submit">
                    Envoyer le message 🚀
                </button>
            </form>
        </div>
    </div>
@endsection