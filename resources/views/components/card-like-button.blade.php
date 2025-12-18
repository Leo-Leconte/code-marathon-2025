@auth
    <div class="zone-reactions">
        <form action="{{ route('article.like', $article) }}" method="POST">
            @csrf

            <button class="reaction" type="submit" name="nature" value="1">
                <i class='bx bx-like'></i>
                <span>{{ $article->likes()->wherePivot('nature', true)->count() }}</span>
            </button>

            <button class="reaction" type="submit" name="nature" value="0">
                <i class='bx bx-dislike'></i>
                <span>{{ $article->likes()->wherePivot('nature', false)->count() }}</span>
            </button>

            <div class="reaction neutre">
                <i class='bx bx-message-rounded-dots'></i>
                <span>{{ $article->avis ? $article->avis->count() : 0 }}</span>
            </div>
        </form>
    </div>
@endauth
