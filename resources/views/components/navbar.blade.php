<nav class="navigation">
    <div class="logo">
    <a href="{{ route('accueil') }}">
        <img src="{{ Vite::asset('resources/images/logo.png') }}" alt="Motown Avenue">
    </a>
    </div>

    <div class="liens">
        <a href="{{ route('accueil') }}">Accueil</a>
        <a href="{{ route('articles') }}">Articles</a>
        <a href="{{ route('user.redacteurs') }}">Redacteurs</a>
        <a href="{{ route('contact') }}">Contact</a>
    </div>

    <form action="{{ route('search') }}" method="GET" class="recherche">
<span class="icone-recherche">
    <i class="bx bx-search"></i>
</span>

        <input type="text" name="q" placeholder="Recherche...">
    </form>

    <div class="actions">
        @auth
            <a href="{{ route('user.show', Auth::user()) }}" class="bouton-inscription">
                {{ Auth::user()->name }}
            </a>

            <a href="{{ route('logout') }}"
               onclick="event.preventDefault(); document.getElementById('logout-form').submit();"
               class="bouton-inscription">
                Logout
            </a>

            <form id="logout-form" action="{{ route('logout') }}" method="POST">
                @csrf
            </form>
        @else
            <a href="{{ route('login') }}" class="bouton-inscription">Login</a>
            <a href="{{ route('register') }}" class="bouton-inscription">Register</a>
        @endauth
    </div>
</nav>
