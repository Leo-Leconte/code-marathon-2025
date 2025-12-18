@auth
    @if(Auth::id() !== $user->id)
        <form action="{{ route('user.follow', $user->id) }}" method="POST">
            @csrf
            <button type="submit">
                {{ $estDejaSuivi ? 'Ne plus suivre' : 'Suivre' }}
            </button>
        </form>
    @endif
@endauth