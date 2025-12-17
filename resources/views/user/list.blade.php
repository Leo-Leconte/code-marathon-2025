@extends('components.layout.app')

@section('contenu')
    <div class="container mx-auto px-4 py-8">
        <h1 class="text-2xl font-bold mb-6">{{ $title }}</h1>

        <div class="bg-white shadow rounded-lg p-6">
            @if($users->isEmpty())
                <p class="text-gray-500">La liste est vide.</p>
            @else
                <ul class="space-y-4">
                    @foreach($users as $u)
                        <li class="flex items-center justify-between border-b pb-2 last:border-0">
                            <a href="{{ route('user.show', $u->id) }}" class="font-semibold text-lg hover:text-blue-600">
                                {{ $u->name }}
                            </a>
                            {{-- On pourrait remettre un bouton suivre ici --}}
                        </li>
                    @endforeach
                </ul>
            @endif
        </div>
    </div>
@endsection