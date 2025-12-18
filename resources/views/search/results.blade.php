<x-layout.app title="Résultats de recherche pour '{{ $query }}'">

@section('contenu')
    <div class="container mx-auto px-4 py-8">
        <h1 class="text-2xl font-bold mb-6">Résultats pour : "<span class="text-blue-600">{{ $query }}</span>"</h1>

        {{-- ================= UTILISATEURS TROUVÉS ================= --}}
        <div class="mb-10">
            <h2 class="text-xl font-semibold mb-4 border-b pb-2 flex items-center">
                👤 Utilisateurs ({{ $users->count() }})
            </h2>
            @if($users->isEmpty())
                <p class="text-gray-500 italic">Aucun utilisateur trouvé.</p>
            @else
                <div class="grid grid-cols-1 sm:grid-cols-2 md:grid-cols-3 gap-4">
                    @foreach($users as $user)
                        <a href="{{ route('user.show', $user->id) }}" class="flex items-center bg-white p-4 rounded-lg shadow hover:shadow-md transition hover:bg-gray-50">
                            {{-- Avatar basique si tu en as un, sinon un cercle coloré --}}

                            <span class="font-semibold text-gray-800">{{ $user->name }}</span>
                        </a>
                    @endforeach
                </div>
            @endif
        </div>

        {{-- ================= ARTICLES TROUVÉS ================= --}}
        <div>
            <h2 class="text-xl font-semibold mb-4 border-b pb-2 flex items-center">
                📰 Articles ({{ $articles->count() }})
            </h2>
            @if($articles->isEmpty())
                <p class="text-gray-500 italic">Aucun article trouvé.</p>
            @else
                <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-6">
                    @foreach($articles as $article)
                        <div class="bg-white rounded-lg shadow overflow-hidden hover:shadow-lg transition duration-300">

                            {{-- 👇 AJOUT DE L'IMAGE ICI 👇 --}}
                            <a href="{{ route('article.show', $article->id) }}">
                                <img src="{{ $article->image ? asset($article->image) : 'https://via.placeholder.com/400x200?text=Pas+d\'image' }}"
                                     alt="{{ $article->titre }}"
                                     class="w-full h-40 object-cover">
                            </a>

                            <div class="p-4">
                                <h3 class="font-bold text-lg mb-2 leading-tight">
                                    <a href="{{ route('article.show', $article->id) }}" class="hover:text-blue-600">
                                        {{ $article->titre }}
                                    </a>
                                </h3>
                                <p class="text-gray-600 text-sm mb-4 line-clamp-3">
                                    {{ $article->resume }}
                                </p>
                                <a href="{{ route('article.show', $article->id) }}" class="inline-block text-blue-600 hover:text-blue-800 text-sm font-semibold transition">
                                    Lire l'article →
                                </a>
                            </div>
                        </div>
                    @endforeach
                </div>
            @endif
        </div>
    </div>
@endsection
</x-layout.app>