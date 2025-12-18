<div class="card-redacteur">
    <div class="redacteur-header">
        <h3>{{ $user->name }}</h3>
    </div>

    <div class="redacteur-info">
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
        <p><strong>Email:</strong> {{ $user->email }}</p>
        <p><strong>Membre depuis:</strong> {{ $user->created_at->format('d/m/Y') }}</p>
    </div>

    <div class="redacteur-stats">
        <x-stat-badge :user="$user" :value="$user->mes_articles_count ?? 0" string="Articles" route="user.show"/>
        <x-stat-badge :user="$user" :value="$user->suiveurs_count ?? 0" string="Abonnés" route="user.followers"/>
        <x-stat-badge :user="$user" :value="$user->suivis_count ?? 0" string="Abonnements" route="user.followings"/>
        <x-stat-badge :user="$user" :value="$user->likes_count ?? 0" string="Likes" route="user.show"/>
    </div>

    <div class="redacteur-actions">
        <a href="{{ route('user.show', $user->id) }}" class="btn-profile">
            Voir le profil
        </a>
        @auth
            <x-follow-button
                :user="$user"
                :estDejaSuivi="Auth::check() ? $user->suiveurs->contains(Auth::id()) : false"
            />
        @endauth
    </div>
</div>
