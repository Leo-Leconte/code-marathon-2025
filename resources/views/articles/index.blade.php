<x-layout.app title="Liste des articles">
    @section('contenu')
        @auth
            <a href="{{ route('articles.create') }}">Créer un article</a>
        @endauth

            <h1>Liste des articles</h1>

            {{-- Formulaire de filtres --}}
            <form method="GET" action="{{ route('articles') }}" style="display:flex; gap:8px; align-items:center; margin-bottom: 12px;">
                <select name="rythme_id">
                    <option value="">-- Rythme --</option>
                    @foreach($rythmes as $r)
                        <option value="{{ $r->id }}" {{ request('rythme_id') == $r->id ? 'selected' : '' }}>{{ $r->texte }}</option>
                    @endforeach
                </select>

                <select name="accessibilite_id">
                    <option value="">-- Accessibilité --</option>
                    @foreach($accessibilites as $a)
                        <option value="{{ $a->id }}" {{ request('accessibilite_id') == $a->id ? 'selected' : '' }}>{{ $a->texte }}</option>
                    @endforeach
                </select>

                <select name="conclusion_id">
                    <option value="">-- Conclusion --</option>
                    @foreach($conclusions as $c)
                        <option value="{{ $c->id }}" {{ request('conclusion_id') == $c->id ? 'selected' : '' }}>{{ $c->texte }}</option>
                    @endforeach
                </select>

                <button type="submit">Filtrer</button>
                <a href="{{ route('articles') }}" style="margin-left:8px;">Effacer</a>
            </form>

            <div>
                @forelse($articles as $article)
                    <x-card-article :article="$article" />
                @empty
                    <p>Aucun article disponible pour le moment.</p>
                @endforelse
            </div>

            {{ $articles->links() }}
    @endsection
</x-layout.app>
