@extends('site.home.index')

@section('meta_title', $gamme->meta_title)
@section('meta_description', $gamme->meta_description)
@section('org_title', $gamme->meta_title)
@section('org_description', $gamme->meta_description)
@section('org_image',  "https://algovita.tn/".$gamme->image)

@section('content')

<div class="hero">
  <div class="hero__background lazyload"
    data-bgset="{{ url('/') }}/{{ $gamme->image }}"
    data-sizes="auto">
    <div class="hero__background-poor"
      style="background-image: url('{{ url('/') }}/{{ $gamme->image }}');">
    </div>
  </div>
  <div class="hero__content">
    <div class="hero__inner">
      <h1 class="hero__title"><ins>La Gamme</ins> {{ $gamme->name }}</h1>
    </div>
  </div>
</div>

<div class="push push--fake">
  <div id="shopify-section-collection-push-2" class="shopify-section push"></div>
</div>

<div class="collection__intro">
  <div class="container container--mini">
    {!! $gamme->description !!}
  </div>
</div>

<div class="container">
  <div class="products__wrapper">

    {{-- Products --}}
    @if($products->count() > 0)
      @foreach($products as $product)
        <div class="product product--teaser">
          <a href="{{ url('/') }}/gammes/{{ $gamme->categorie->model }}/{{ $gamme->model }}/{{ $product->model }}" title="{{ $product->name }}">
            @if($product->discount)
              <span class="product__sticker" style="color: #9238ff;">-{{ $product->discount }}%</span>
            @endif
            <div class="product__image">
              <img
                src="{{ $product->image ? url('/').'/'.$product->image : url('/').'/images/empty-image-250X250.png' }}"
                data-src="{{ $product->image ? url('/').'/'.$product->image : url('/').'/images/empty-image-250X250.png' }}"
                data-widths="[240, 480]" data-ratio="container" data-sizes="auto"
                class="lazyload product__image-regular" alt="{{ $product->name }}" />

              @if($product->couverture)
                <img
                  src="{{ url('/').'/'.$product->couverture }}"
                  data-src="{{ url('/').'/'.$product->couverture }}"
                  data-widths="[240, 480]" data-ratio="container" data-sizes="auto"
                  class="lazyload product__image-hover" alt="{{ $product->name }}" />
              @endif
              <div class="product__banner"></div>
            </div>
          </a>

          <div class="product__data">
            <h3 class="product__title">{{ \Illuminate\Support\Str::limit($product->name, 53, '...') }}</h3>
            <div class="product__subtitle">{{ $product->function }}</div>

            {{-- Prices --}}
            @if($product->discountPrice)
              <div class="product__prices">
                <span class="product__prices-oldprice"><span class="mw-price">{{ $product->price }} DT</span></span>
                <span class="product__prices-price"><span class="mw-price">{{ $product->discountPrice }} DT</span></span>
              </div>
            @else
              <span class="product__prices-price"><span class="mw-price">{{ $product->price }} DT</span></span><br>
            @endif

            {{-- Special prices --}}
            @if($product->categorie_id != 3 && $product->categorie_id)
              @if($product->discountPrice)
                <span class="product__prices-price" style="color: gray;font-style: italic;">
                  <span class="mw-price">{{ $info->name_specialprice }}</span>
                  <span class="mw-price">{{ $product->specialPriceDiscount }}<span style="color:red;font-size: 20px;">*</span> DT  -  {{ $product->vipPriceDiscount }}<span style="color:red;font-size: 20px;">*</span> DT</span>
                </span>
              @else
                <span class="product__prices-price" style="color: gray;font-style: italic;">
                  <span class="mw-price">{{ $info->name_specialprice }}</span>
                  <span class="mw-price">{{ $product->specialPrice }}<span style="color:red;font-size: 20px;">*</span> DT  -  {{ $product->vipPrice }}<span style="color:red;font-size: 20px;">*</span> DT</span>
                </span>
              @endif
            @else
              @if($product->discountPrice)
                <span class="product__prices-price" style="color: gray;font-style: italic;">
                  <span class="mw-price">{{ $info->name_specialprice }} {{ $product->specialPriceDiscount }}<span style="color:red;font-size: 20px;">*</span> DT</span>
                </span>
              @else
                <span class="product__prices-price" style="color: gray;font-style: italic;">
                  <span class="mw-price">{{ $info->name_specialprice }} {{ $product->specialPrice }}<span style="color:red;font-size: 20px;">*</span> DT</span>
                </span>
              @endif
            @endif
          </div>

          <button class="btn btn--card" onclick="addToCart({{ $product->id }})">
            @if($gamme->categorie->name == "BIOACTIVE")
              <span class="btn__label">Réserver</span>
            @else
              <span class="btn__label">Ajouter au panier</span>
            @endif
            <img class="btn__img" src="{{ url('/') }}/addcart.png" />
          </button>
        </div>
      @endforeach
    @endif

    {{-- Packs --}}
    @if($packs->count() > 0)
      @foreach($packs as $packe)
        @if(!$packe->hidden)
          <div class="product product--teaser">
            <a href="{{ url('/') }}/packs-coffrets/{{ $packe->model }}" title="{{ $packe->name }}">
              @if($packe->discount)
                <span class="product__sticker" style="color: #9238ff;">-{{ $packe->discount }}%</span>
              @endif
              <div class="product__image">
                <img
                  src="{{ $packe->image ? url('/').'/'.$packe->image : url('/').'/images/empty-image-250X250.png' }}"
                  data-src="{{ $packe->image ? url('/').'/'.$packe->image : url('/').'/images/empty-image-250X250.png' }}"
                  data-widths="[240, 480]" data-ratio="container" data-sizes="auto"
                  class="lazyload product__image-regular" alt="{{ $packe->name }}" />
                <div class="product__banner"></div>
              </div>
            </a>
            <div class="product__data">
              <h3 class="product__title">{{ \Illuminate\Support\Str::limit($packe->name, 80, '...') }}</h3>
              <div class="product__subtitle">{{ $packe->function }}</div>

              @if($packe->discountPrice)
                <div class="product__prices">
                  <span class="product__prices-oldprice"><span class="mw-price">{{ $packe->price }} DT</span></span>
                  <span class="product__prices-price"><span class="mw-price">{{ $packe->discountPrice }} DT</span></span>
                </div>
              @else
                <span class="product__prices-price"><span class="mw-price">{{ $packe->price }} DT</span></span><br>
              @endif

              <span class="product__prices-price" style="color: gray;font-style: italic;">
                <span class="mw-price">{{ $info->name_specialprice }} {{ $packe->discountPrice ? $packe->specialPriceDiscount : $packe->specialPrice }}<span style="color:red;font-size: 20px;">*</span> DT</span>
              </span>
            </div>

            <button class="btn btn--card" onclick="addToCartPack({{ $packe->id }})">
              <span class="btn__label">Ajouter au panier</span>
              <img class="btn__img" src="{{ url('/') }}/addcart.png" />
            </button>
          </div>
        @endif
      @endforeach
    @endif

  </div>
</div>

{{-- Show “Aucun résultat” only if no products and no packs --}}
@if($products->count() === 0 && $packs->count() === 0)
  <div class="collection__intro">
    <div class="container container--mini">
      <div class="empty"><div class="empty__subtitle">Aucun résultat pour votre recherche.</div></div>
    </div>
  </div>
@endif

@endsection
