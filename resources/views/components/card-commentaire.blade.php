<div class="comment-card" data-comment-id="{{ $c->id ?? '' }}">
    @php
        // accepter soit $avis soit $commentaire pour compatibilité
        $c = $avis ?? $commentaire ?? null;
    @endphp

    @if($c)
        <div class="comment-header">
            <x-card-user :user="$c->user" />
            <span class="comment-date">{{ $c->created_at ? $c->created_at->format('d/m/Y H:i') : '' }}</span>
        </div>

        <div class="comment-body">
            {!! nl2br(e($c->contenu ?? '')) !!}
        </div>
    @else
        <div>Aucun commentaire disponible.</div>
    @endif
</div>