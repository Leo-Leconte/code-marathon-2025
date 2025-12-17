<div>
    @php
        // accepter soit $avis soit $commentaire pour compatibilité
        $c = $avis ?? $commentaire ?? null;
    @endphp

    @if($c)
        <div>
            @if(isset($c->user) && !empty($c->user->avatar))
                <img src="{{ asset($c->user->avatar) }}" alt="Avatar de {{ $c->user->name }}">
            @else
                <img src="{{ asset('images/default-avatar.png') }}" alt="Avatar">
            @endif
            <div>
                <strong>{{ $c->user->name ?? ($c->auteur ?? 'Anonyme') }}</strong>
                <span>{{ optional($c->created_at)->format('d/m/Y H:i') }}</span>
            </div>
        </div>

        <div>
            {!! nl2br(e($c->contenu ?? '')) !!}
        </div>
    @else
        <div>Aucun commentaire disponible.</div>
    @endif
</div>