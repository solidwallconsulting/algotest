@extends('site.index')
@section('content')

<div class="jumbotron">
  <div class="container">
    <h1 class="jumbotron__title"><ins>Bonjour</ins>@if(Session::has('client')) {{Session::get('client')['firstname']}}
      {{Session::get('client')['last_name']}}@endif
    </h1>
    <div class="jumbotron__actions">
      <a href="{{ url('/') }}/user/logout" class="jumbotron__logout">Déconnexion</a>
    </div>
  </div>
</div>
<div class="container container--mini">
  <div class="account">
    <div class="account__nav">
      <ul>
        <li class="{{ Request::is('user/profile') ? 'active' : '' }}"><a href="/user/profile" title="Profile">Profil</a>
        </li>
        <li class="{{ Request::is('user/orders') ? 'active' : '' }}"><a href="/user/orders" title="Mes commandes">Mes
            commandes</a></li>
        <li class="{{ Request::is('user/delete-account') ? 'active' : '' }}"><a href="/user/delete-account" title="Désactiver mon compte">Désactiver mon compte</a></li>
      </ul>

    </div>
    <div class="account__box">
       <div class="account__line account__line--address account__line--default" data-address="">
                @if(Session::has('client'))
                <div class="account__line-content">
                   
                    <div class="account__line-title">Déactiver mon compte</div>
                     <div class="account__line-address">
                      <p>En désactivant votre compte, toutes les données associées, y compris les informations de profil et l'historique d'activité, seront définitivement supprimées. <br> cette action est réversible</p>
                       <button type="button" class="btn btn--secondary btn--block">Déactiver mon compte</button>
                  </div>
                </div>
                @else
                <div class="account__line-content">
                   <div class="account__line-title">Information générales</div>
                    <div class="account__line-profile">
                      <p>Aucune information disponible</p>
                    </div>
                </div>
                @endif
            </div>
    </div>
  </div>
</div>



@endsection