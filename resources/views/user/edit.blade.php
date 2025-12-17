@extends('components.layout.app')

@section('contenu')
    <div class="container mx-auto px-4 py-8 max-w-lg">
        <div class="bg-white shadow rounded-lg p-6">
            <h1 class="text-2xl font-bold mb-6">Modifier mon profil</h1>

            {{-- Formulaire de modification --}}
            <form action="{{ route('user.update', $user->id) }}" method="POST" class="space-y-4">
                @csrf
                @method('PUT')

                <div>
                    <label class="block text-gray-700">Nom</label>
                    <input type="text" name="name" value="{{ old('name', $user->name) }}" class="w-full border rounded p-2">
                </div>

                <div>
                    <label class="block text-gray-700">Email</label>
                    <input type="email" name="email" value="{{ old('email', $user->email) }}" class="w-full border rounded p-2">
                </div>

                <button type="submit" class="w-full bg-blue-600 text-white py-2 rounded hover:bg-blue-700">
                    Enregistrer les modifications
                </button>
            </form>

            <hr class="my-8">

            {{-- Zone de danger : Suppression --}}
            <h2 class="text-xl font-bold text-red-600 mb-4">Zone de danger</h2>
            <form action="{{ route('user.destroy', $user->id) }}" method="POST" onsubmit="return confirm('Êtes-vous sûr de vouloir supprimer votre compte définitivement ?');">
                @csrf
                @method('DELETE')
                <button type="submit" class="w-full bg-red-100 text-red-700 border border-red-300 py-2 rounded hover:bg-red-200">
                    Supprimer mon compte
                </button>
            </form>
        </div>
    </div>
@endsection