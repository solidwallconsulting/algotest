@extends('site.home.index')
@section('meta_title', $skin->meta_title)
@section('meta_description', $skin->meta_description)
@section('org_title', $skin->meta_title)
@section('org_description', $skin->meta_description)
@section('org_image',  "https://algovita.tn/".$skin->image)
@section('content')
<div class="hero">
    <div class="hero__background lazyload"
      data-bgset="{{ url('/')}}/{{$skin->image}}"
      data-sizes="auto">
      <div class="hero__background-poor"
        style="background-image: url('{{ url('/')}}/{{$skin->image}}');">
      </div>
    </div>
    <div class="hero__content">
      <div class="hero__inner">
        <h1 class="hero__title"><ins>{{$skin->name}}</ins>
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
  <div class="collection__intro">
    <div class="container container--mini">
      {!! $skin->description !!}
    </div>
  </div>
  @if($skin->products->count() > 0)
  <div class="container">
   
    <div class="products__wrapper">
      @foreach($skin->products as $product)
        @if($product->hidden == 0)
        <div class="product product--teaser">
              <a href="{{ url('/')}}/skintypes/{{$skin->model}}/{{$product->model}}" title="{{$product->name}}">
              @if($product->discount != null)
              <span class="product__sticker" style="color: #9238ff;">-{{$product->discount}}%</span>
              @endif
              <div class="product__image">
               @if($product->image != null)
                <img
                  src="{{ url('/')}}/{{$product->image}}"
                  data-src="{{ url('/')}}/{{$product->image}}"
                  data-widths="[240, 480]" data-ratio="container" data-sizes="auto"
                  class="lazyload product__image-regular" alt="{{$product->name}}" />
                @else
                <img
                  src="{{url('/')}}/images/empty-image-250X250.png"
                  data-src="{{url('/')}}/images/empty-image-250X250.png"
                  data-widths="[240, 480]" data-ratio="container" data-sizes="auto"
                  class="lazyload product__image-regular" alt="{{$product->name}}" />
                @endif
                 @if($product->couverture != null) 
                  <img src="{{ url('/')}}/{{$product->couverture}}"
                  data-src="{{ url('/')}}/{{$product->couverture}}"
                  data-widths="[240, 480]" data-ratio="container" data-sizes="auto"
                  class="lazyload product__image-hover" alt="{{$product->name}}" />
                 @endif
                <div class="product__banner">

                </div>
              </div>
              </a>
              <div class="product__data">
                <h3 class="product__title">{{\Illuminate\Support\Str::limit($product->name, $limit = 53, $end = '...')}}</h3>
                <div class="product__subtitle">
                {{$product->function}}
                </div>
                @if($product->discountPrice != null)
                <div class="product__prices">
                  <span class="product__prices-oldprice">
                    <span class=mw-price>{{$product->price}} DT</span>
                  </span>
                  <span class="product__prices-price">
                    <span class=mw-price>{{$product->discountPrice}} DT</span>
                  </span>
                </div>
                @else
                  <span class="product__prices-price">
                    <span class=mw-price>{{$product->price}} DT</span>
                  </span>
                  <br>
                @endif    
                @if($product->categorie_id != 3 && $product->categorie_id != null) 
                  @if($product->discountPrice != null) 
                    <span class="product__prices-price" style="color: gray;font-style: italic;">
                     <span class=mw-price>{{ $info->name_specialprice }}</span>
                     <span class=mw-price>{{ $product->specialPriceDiscount }}<span style="color:red;font-size: 20px;px">*</span> DT  -  {{ $product->vipPriceDiscount }}<spam style="color:red;font-size: 20px;px">*</spam> DT
                    </span>
                  @else
                    <span class="product__prices-price" style="color: gray;font-style: italic;">
                      <span class=mw-price>{{ $info->name_specialprice }}</span>
                      <span class=mw-price>{{ $product->specialPrice }}<span style="color:red;font-size: 20px;px">*</span> DT  -  {{ $product->vipPrice }}<spam style="color:red;font-size: 20px;px">*</spam> DT
                    </span>
                  @endif
                @else
                  @if($product->discountPrice != null) 
                  <span class="product__prices-price" style="color: gray;font-style: italic;">
                     <span class=mw-price>{{$info->name_specialprice}} {{ $product->specialPriceDiscount }}<span style="color:red;font-size: 20px;px">*</span> DT</span>
                    </span> 
                  @else 
                    <span class="product__prices-price" style="color: gray;font-style: italic;">
                     <span class=mw-price>{{$info->name_specialprice}} {{ $product->specialPrice }}<span style="color:red;font-size: 20px;px">*</span> DT</span>
                    </span> 
                  @endif    
                @endif
              </div>
              
              <button class="btn btn--card" onclick="addToCart({{$product->id}})">
                    <span class="btn__label">Ajouter au panier</span><img class="btn__img" src="{{ url('/')}}/addcart.png" />
              </button>
        </div>
        @endif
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