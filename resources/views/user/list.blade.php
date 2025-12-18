<x-layout.app>

@section('contenu')
    <div>
        <h1>{{ $title }}</h1>

        <div>
            @if($users->isEmpty())
                <p>La liste est vide.</p>
            @else
                <ul>
                    @foreach($users as $user)
                        <li>
                            <x-card-user :user="$user" />
                        </li>
                    @endforeach
                </ul>
            @endif
        </div>
    </div>
@endsection

</x-layout.app>