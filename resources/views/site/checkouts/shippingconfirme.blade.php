@extends('site.index')
@section('content')

<div class="jumbotron">
  <div class="container"><h1 class="jumbotron__title"><ins>Votre Commande</ins> est bien enregistrée
</h1></div>
</div>
<div class="container container--mini">
  <div class="login">
    <div class="form form--parsley form--login">
       <div class="collection__intro">
            <div class="container container--mini">
               @foreach (['error', 'warning', 'success', 'info'] as $message)
                @if(Session::has($message))
                  <div class="empty">
                    <div class="empty__subtitle">{{ Session::get($message) }}</div>
                    <a class="btn btn--primary" href="{{ url('/')}}">Continuer votre achat</a> 
                  </div>  
                @endif
               @endforeach
            </div>
        </div>
    </div>
    </div>
  </div>
</div>
@endsection