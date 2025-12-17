<div class="comment-card" data-comment-id="{{ $c->id ?? '' }}">
    @php
        // accepter soit $avis soit $commentaire pour compatibilité
        $c = $avis ?? $commentaire ?? null;
    @endphp

    @if($c)
        <div class="comment-header">
            @if(isset($c->user) && !empty($c->user->avatar))
                <img class="comment-avatar" src="{{ asset('storage/articles' . $c->user->avatar) }}" alt="Avatar de {{ $c->user->name }}">
            @else
                <img class="comment-avatar" src="{{ asset('images/default-avatar.png') }}" alt="Avatar">
            @endif
            <div class="comment-meta">
                <strong>{{ $c->user->name ?? ($c->auteur ?? 'Anonyme') }}</strong>
                <span class="comment-date">{{ optional($c->created_at)->format('d/m/Y H:i') }}</span>
            </div>
        </div>

        <div class="comment-body">
            {!! nl2br(e($c->contenu ?? '')) !!}
        </div>
    @else
        <div>Aucun commentaire disponible.</div>
    @endif
</div>