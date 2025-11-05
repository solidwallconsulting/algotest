@extends('site.home.index')
@section('meta_title', $pack->name)
@section('content')

<div class="hero">
    <div class="hero__background lazyload"
      data-bgset="{{ url('/')}}/{{$pack->image}}"
      data-sizes="auto">
      <div class="hero__background-poor"
        style="background-image: url('{{ url('/')}}/{{$pack->image}}');">
      </div>
    </div>
    <div class="hero__content">
      <div class="hero__inner">
        <h1 class="hero__title"><ins>{{$pack->name}}</ins>
        </h1>
      </div>
    </div>
  </div>
  <div class="push push--fake">
    <div id="shopify-section-collection-push-2" class="shopify-section push">

    </div>
  </div>

  <div id="shopify-section-collection-filters" class="shopify-section">

    <div data-products-init
      data-collection-no-results='<div class="empty"><div class="empty__subtitle">Aucun résultat pour votre recherche.</div>  </div>'>
    </div>
  </div>
  @if($packs->count() > 0)
  <div class="container">
   
    <div class="products__wrapper">
      @foreach($packs as $packe)
        <div class="product product--teaser">
              <a href="{{ url('/')}}/packs-coffrets/{{$packe->model}}" title="{{$packe->name}}">
              @if($packe->discount != null)
              <span class="product__sticker" style="color: #9238ff;">-{{$packe->discount}}%</span>
              @endif
              <div class="product__image">
                @if($packe->image != null)
                <img
                  src="{{ url('/')}}/{{$packe->image}}"
                  data-src="{{ url('/')}}/{{$packe->image}}"
                  data-widths="[240, 480]" data-ratio="container" data-sizes="auto"
                  class="lazyload product__image-regular" alt="{{$packe->name}}" />
                @else
                <img
                  src="{{url('/')}}/images/empty-image-250X250.png"
                  data-src="{{url('/')}}/images/empty-image-250X250.png"
                  data-widths="[240, 480]" data-ratio="container" data-sizes="auto"
                  class="lazyload product__image-regular" alt="{{$packe->name}}" />
                @endif
                
                <div class="product__banner">
                </div>
              </div>
              </a>
              <div class="product__data">
                <h3 class="product__title">{{\Illuminate\Support\Str::limit($packe->name, $limit = 80, $end = '...')}}</h3>
                @if($packe->discountPrice != null)
                <div class="product__prices">
                  <span class="product__prices-oldprice">
                    <span class=mw-price>{{$packe->price}} DT</span>
                  </span>
                  <span class="product__prices-price">
                    <span class=mw-price>{{$packe->discountPrice}} DT</span>
                  </span>
                </div>
                @else
                  <span class="product__prices-price">
                    <span class=mw-price>{{$packe->price}} DT</span>
                  </span>
                  <br>
                @endif      
                @if($packe->discountPrice != null)     
                <span class="product__prices-price" style="color: gray;font-style: italic;">
                  <span class=mw-price>{{$info->name_specialprice}} {{$packe->specialPriceDiscount}}<span style="color:red;font-size: 20px;px">*</span> DT</span>
                </span>
                @else
                <span class="product__prices-price" style="color: gray;font-style: italic;">
                  <span class=mw-price>{{$info->name_specialprice}} {{$packe->specialPrice}}<span style="color:red;font-size: 20px;px">*</span> DT</span>
                </span>
                @endif
              </div>
              
              <button class="btn btn--card" onclick="addToCartPack({{$packe->id}})">
                    <span class="btn__label">Ajouter au panier</span><img class="btn__img" src="{{ url('/')}}/addcart.png" />
              </button>
        </div>
      @endforeach
    </div>
  </div>
  @else
  <div class="collection__intro">
    <div class="container container--mini">
    <div class="empty"><div class="empty__subtitle">Aucun résultat pour votre recherche.</div>  </div>
    </div>
  </div>
  @endif


@endsection
