@if(isset($user)&& $user->avatar&& file_exists(public_path('storage/' . $user->avatar)))
    <img
            src="{{ asset('storage/' . $user->avatar) }}"
            alt="Avatar de {{ $user->name }}"
    >
@else
    <img
            src="{{ Vite::asset('resources/images/no-profile-picture.png') }}"
            alt="Avatar par défaut"
    >
@endif

<a href="{{ route('user.show', $user->id) }}">
    <span>{{ $user->name }}</span>
</a>