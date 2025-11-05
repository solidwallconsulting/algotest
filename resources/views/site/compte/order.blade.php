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
         <li class="{{ Request::is('user/delete-account') ? 'active' : '' }}"><a href="/user/delete-account" title="Désactiver mon compte">Désactiver mon compte</a>
            </li>
      </ul>

    </div>
    <div class="account__box">
      @if($orders->count()>0)
      @foreach($orders as $order)
      <div class="account__line account__line--address account__line--default" data-address="">
        <div class="account__line-content">
          
          <div class="account__line-address">
            <p style="color:#80b9ca">Com: {{ $order->_id }}  
            <span style="color:#00A36C"></span>
            </p>
          </div>
        <div class="account__line-address"><span style="color:#00A36C">Le {{ date('d-m-Y', strtotime($order->orderDate)) }}</span></div>
          <div class="account__line-profile">
            @if(isset($orders->statuses))
              @foreach ($orders->statuses as $v)
                @if($v == end($orders->statuses))
                  @if($v->id == 1)
                     <span style="background:#263238;color:white;">En cours de préparation</span>
                  @elseif($v->id == 2)
                    <span style="background:#263238;color:white;">En cours de livraison</span>
                  @elseif($v->id == 3)
                    <span style="background:#00A36C;color:white;">Livrée et payée</span>
                  @elseif($v->id == 4)
                    <span style="background:#FFA500;color:white;">Annulée</span>
                  @elseif($v->id == 5)
                    <span style="background:#FF0000;color:white;">Retournée</span>
                  @elseif($v->id == 6)
                    <span style="background:#FFFF00;color:white;">En attente</span>
                  @endif
                @endif
              @endforeach
            @endif
          </div>
          <br>
          <div class="account__line-title">Produits et packs :</div>
          <div class="account__line-profile">
            @if(isset($order->products) && count($order->products)>0)
            @foreach($order->products as $p)
            <p>{{ $p->product->name }} <span style="color:red"> * {{ $p->quantity }}</span>  ={!! $p->quantity * $p->product->price !!} DT</p>
            @endforeach
            @endif
            @if(isset($order->packs) && count($order->packs)>0)
            @foreach($order->packs as $pk)
            <p>{{ $pk->pack->name }}  <span style="color:red"> * {{ $pk->quantity }}</span>  ={!! $pk->quantity * $pk->pack->price !!} DT</p>
            @endforeach
            @endif
            @if($order->newCard == true)
            <p> Card privilège  <span style="color:red"> * 1</span>  =24 DT</p>
            @endif
          </div>
          <br>
          <div class="account__line-title">Sous total :  {{ $order->orderAmount}} DT</div>
          <div class="account__line-title">Prix ​​de livraison :  {{ $order->shippingCost }} DT</div>
          <div class="account__line-title">Cumul :  {{ $order->cumulation }} DT</div>
          <div class="account__line-title">Total :  {{ $order->totalAmount }} DT</div>
          <br>
          <div class="account__line-title">Mon adresse de livraisson :</div>
          <div class="account__line-address">
            <p>
              {{ $order->shippingGovernorate }}, {{ $order->shippingDelegation }}, {{ $order->shippingAddress }}
            </p>
          </div>
        </div>
      </div>
      @endforeach
      @else
      <div class="empty">
        <div class="empty__subtitle">Vous n'avez pas (encore) passé de commande.</div>
      </div>
      @endif
    </div>
  </div>
</div>



@endsection