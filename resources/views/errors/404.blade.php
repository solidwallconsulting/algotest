@extends('site.home.index')
@section('content')

<div class="text-center mt-5">
    <h1 class="display-4">404</h1>
    <p class="lead">Désolé, la page que vous cherchez est introuvable.</p>
    <a href="{{ url('/') }}" class="btn btn-primary">Retour à l'accueil</a>
</div>
@endsection