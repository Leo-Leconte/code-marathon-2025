<nav>
    <a href="{{route('accueil')}}">Accueil</a>
    <a href="{{route('articles')}}">Articles</a>
    <a href="{{route('test-vite')}}">Test Vite</a>
    <a href="{{route('contact')}}">Contact</a> {{-- J'ai corrigé le lien contact aussi si la route existe --}}

    @auth
        <a href="{{ route('user.show', Auth::user()) }}">{{ Auth::user()->name }}</a>

        <a href="{{route("logout")}}"
           onclick="document.getElementById('logout').submit(); return false;">Logout</a>
        <form id="logout" action="{{route("logout")}}" method="post">
            @csrf
        </form>
    @else
        <a href="{{route("login")}}">Login</a>
        <a href="{{route("register")}}">Register</a>
    @endauth
    <form action="{{ route('search') }}" method="GET" class="flex items-center ml-4">
        <input type="text" name="q" placeholder="Rechercher..." class="border rounded-l px-2 py-1 text-black">
        <button type="submit" class="bg-blue-600 text-white px-3 py-1 rounded-r">🔍</button>
    </form>
</nav>