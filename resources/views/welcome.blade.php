@extends("components.layout.app")

@section('contenu')
    C'est le point de départ.
    <button><a href="{{route('article')}}">Test article</a></button>
@endsection