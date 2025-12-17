<x-layout.app>
    @section('contenu')
        <form>
            <label for="sujet">Sujet du message :</label>
            <select name="sujet" id="sujet" required>
                <option value="">-- Choisissez un sujet --</option>
                <option value="bug">Signaler un bug</option>
                <option value="partenariat">Demande de partenariat</option>
                <option value="autre">Autre demande</option>
            </select>
            <input type="text" name="name" placeholder="Votre nom" required>
            <input type="email" name="email" placeholder="Votre email" required>
            <textarea name="message" placeholder="Votre message" required></textarea>
            <button type="submit">Envoyer</button>
        </form>
    @endsection
</x-layout.app>