<x-layout.app>

@section('contenu')
    <div>
        <h1>{{ $title }}</h1>

        <div>
            <x-card-user :users="$users"/>
        </div>
    </div>
@endsection

</x-layout.app>