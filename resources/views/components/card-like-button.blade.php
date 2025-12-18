@auth
    <form action="{{ route('article.like', $article) }}" method="POST">
        @csrf

        <button type="submit" name="nature" value="1">
            J’aime
        </button>

        <button type="submit" name="nature" value="0">
            Je n’aime pas
        </button>
    </form>

    <p>
        Likes : {{ $article->likes()->wherePivot('nature', true)->count() }} |
        Dislikes : {{ $article->likes()->wherePivot('nature', false)->count() }}
    </p>
@endauth
