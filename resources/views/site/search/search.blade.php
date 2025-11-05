@extends('site.index')
@section('meta_title', 'Cherchez des produits')
@section('org_title', 'Cherchez des produits')
@section('content')
<div class="jumbotron">
  @if(isset($products))
  @if($products->count() > 0)
  <div class="container">
    <h1 class="jumbotron__title">
      <ins>
        <span class="fr-snrs active">{{ $products->count() }} résultats</span>
      </ins> pour « {{ $search }} »
    </h1>
  </div>
  @else
  <div class="container">
    <h1 class="jumbotron__title">
      <ins>
        <span class="fr-snrs active">0 résultats</span>
      </ins> pour « {{ $search }} »
    </h1>
  </div>
  @endif
  @else
  <div class="container">
    <h1 class="jumbotron__title">
      <ins>
        Cherchez des produits
      </ins>
    </h1>
  </div>
  @endif
</div>

<div class="container">
  <div class="search">

    <div class="search__form form form--parsley">
      <form method="post" action="{{ route('search') }}">
       @csrf
        <input type="hidden" name="q" value="a*">
        <input search-fake-input="" type="search" name="search" placeholder="Search for a product" required="">
        <button type="submit">OK</button>
      </form>
    </div>
    @if(isset($products))
    <div>
      <div class="search__results">
        @if($products->count() > 0)
        <div class="search__results-title"><span class="fr-snrs active">Produits({{ $products->count() }})</span></div>
        <div class="search__results-content">
          <div class="products__wrapper snrs-products-search">
            @foreach($products as $p)
              @if($p->categorie != NULL && $p->gamme != NULL)
                <div class="product product--teaser">
                  <a href="{{ url('/')}}/gammes/{{$p->categorie->model}}/{{$p->gamme->model}}/{{$p->model}}">
                  @if($p->discount != null)
                  <span class="product__sticker" style="color: #9238ff;">-{{$p->discount}}%</span>
                  @endif
                  <div class="product__image">
                    @if($p->image != null)
                    <img
                      src="{{ url('/')}}/{{$p->image}}"
                      data-src="{{ url('/')}}/{{$p->image}}"
                      data-widths="[240, 480]" data-ratio="container" data-sizes="auto"
                      class="lazyload product__image-regular" alt="{{$p->name}}" />
                    @else
                    <img
                      src="{{url('/')}}/images/empty-image-250X250.png"
                      data-src="{{url('/')}}/images/empty-image-250X250.png"
                      data-widths="[240, 480]" data-ratio="container" data-sizes="auto"
                      class="lazyload product__image-regular" alt="{{$p->name}}" />
                    @endif
                    @if($p->couverture != null)
                    <img
                      src="{{ url('/')}}/{{$p->couverture}}"
                      data-src="{{ url('/')}}/{{$p->couverture}}"
                      data-widths="[240, 480]" data-ratio="container" data-sizes="auto"
                      class="lazyload product__image-hover" alt="{{$p->name}}" />
                    @endif  
                    <div class="product__banner">
    
                    </div>
                  </div>
                  </a>
                  <div class="product__data">
                    <h3 class="product__title">{{\Illuminate\Support\Str::limit($p->name, $limit = 53, $end = '...')}}</h3>
                    <div class="product__subtitle">
                    {{$p->function}}
                    </div>
                    @if($p->discountPrice != null)
                    <div class="product__prices">
                      <span class="product__prices-oldprice">
                        <span class=mw-price>{{$p->price}} DT</span>
                      </span>
                      <span class="product__prices-price">
                        <span class=mw-price>{{$p->discountPrice}} DT</span>
                      </span>
                    </div>
                    @else
                      <span class="product__prices-price">
                        <span class=mw-price>{{$p->price}} DT</span>
                      </span>
                      <br>
                    @endif
                    @if($p->categorie_id != 3 && $p->categorie_id != null) 
                  @if($p->discountPrice != null) 
                    <span class="product__prices-price" style="color: gray;font-style: italic;">
                     <span class=mw-price>{{ $info->name_specialprice }}</span>
                     <span class=mw-price>{{ $p->specialPriceDiscount }}<span style="color:red;font-size: 20px;px">*</span> DT  -  {{ $p->vipPriceDiscount }}<spam style="color:red;font-size: 20px;px">*</spam> DT
                    </span>
                  @else
                    <span class="product__prices-price" style="color: gray;font-style: italic;">
                      <span class=mw-price>{{ $info->name_specialprice }}</span>
                      <span class=mw-price>{{ $p->specialPrice }}<span style="color:red;font-size: 20px;px">*</span> DT  -  {{ $p->vipPrice }}<spam style="color:red;font-size: 20px;px">*</spam> DT
                    </span>
                  @endif
                @else
                  @if($p->discountPrice != null) 
                  <span class="product__prices-price" style="color: gray;font-style: italic;">
                     <span class=mw-price>{{$info->name_specialprice}} {{ $p->specialPriceDiscount }}<span style="color:red;font-size: 20px;px">*</span> DT</span>
                    </span> 
                  @else 
                    <span class="product__prices-price" style="color: gray;font-style: italic;">
                     <span class=mw-price>{{$info->name_specialprice}} {{ $p->specialPrice }}<span style="color:red;font-size: 20px;px">*</span> DT</span>
                    </span> 
                  @endif    
                @endif    
                    
                  </div>
                  
                  <button class="btn btn--card" onclick="addToCart({{$p->id}})">
                        @if($p->categorie->name == "BIOACTIVE")
                         <span class="btn__label">Réserver</span><img class="btn__img" src="{{ url('/')}}/addcart.png" />
                       @else
                         <span class="btn__label">Ajouter au panier</span><img class="btn__img" src="{{ url('/')}}/addcart.png" />
                       @endif
                  </button>
                </div>
              @elseif($p->types->count() > 0)
                <div class="product product--teaser">
                  <a href="{{ url('/')}}/products/{{$p->types[0]->model}}/{{$p->model}}" title="{{$p->name}}">
                  @if($p->discount != null)
                  <span class="product__sticker" style="color: #9238ff;">-{{$p->discount}}%</span>
                  @endif
                  <div class="product__image">
                    @if($p->image != null)
                    <img
                      src="{{ url('/')}}/{{$p->image}}"
                      data-src="{{ url('/')}}/{{$p->image}}"
                      data-widths="[240, 480]" data-ratio="container" data-sizes="auto"
                      class="lazyload product__image-regular" alt="{{$p->name}}" />
                    @else
                    <img
                      src="{{url('/')}}/images/empty-image-250X250.png"
                      data-src="{{url('/')}}/images/empty-image-250X250.png"
                      data-widths="[240, 480]" data-ratio="container" data-sizes="auto"
                      class="lazyload product__image-regular" alt="{{$p->name}}" />
                    @endif
                    @if($p->couverture != null)
                    <img
                      src="{{ url('/')}}/{{$p->couverture}}"
                      data-src="{{ url('/')}}/{{$p->couverture}}"
                      data-widths="[240, 480]" data-ratio="container" data-sizes="auto"
                      class="lazyload product__image-hover" alt="{{$p->name}}" />
                    @endif  
                    <div class="product__banner">
    
                    </div>
                  </div>
                  </a>
                  <div class="product__data">
                    <h3 class="product__title">{{\Illuminate\Support\Str::limit($p->name, $limit = 53, $end = '...')}}</h3>
                    <div class="product__subtitle">
                    {{$p->function}}
                    </div>
                    @if($p->discountPrice != null)
                    <div class="product__prices">
                      <span class="product__prices-oldprice">
                        <span class=mw-price>{{$p->price}} DT</span>
                      </span>
                      <span class="product__prices-price">
                        <span class=mw-price>{{$p->discountPrice}} DT</span>
                      </span>
                    </div>
                    @else
                      <span class="product__prices-price">
                        <span class=mw-price>{{$p->price}} DT</span>
                      </span>
                      <br>
                    @endif
                  @if($p->categorie_id != 3 && $p->categorie_id != null) 
                  @if($p->discountPrice != null) 
                    <span class="product__prices-price" style="color: gray;font-style: italic;">
                     <span class=mw-price>{{ $info->name_specialprice }}</span>
                     <span class=mw-price>{{ $p->specialPriceDiscount }}<span style="color:red;font-size: 20px;px">*</span> DT  -  {{ $p->vipPriceDiscount }}<spam style="color:red;font-size: 20px;px">*</spam> DT
                    </span>
                  @else
                    <span class="product__prices-price" style="color: gray;font-style: italic;">
                      <span class=mw-price>{{ $info->name_specialprice }}</span>
                      <span class=mw-price>{{ $p->specialPrice }}<span style="color:red;font-size: 20px;px">*</span> DT  -  {{ $p->vipPrice }}<spam style="color:red;font-size: 20px;px">*</spam> DT
                    </span>
                  @endif
                @else
                  @if($p->discountPrice != null) 
                  <span class="product__prices-price" style="color: gray;font-style: italic;">
                     <span class=mw-price>{{$info->name_specialprice}} {{ $p->specialPriceDiscount }}<span style="color:red;font-size: 20px;px">*</span> DT</span>
                    </span> 
                  @else 
                    <span class="product__prices-price" style="color: gray;font-style: italic;">
                     <span class=mw-price>{{$info->name_specialprice}} {{ $p->specialPrice }}<span style="color:red;font-size: 20px;px">*</span> DT</span>
                    </span> 
                  @endif    
                @endif  
                  </div>
                  
                  <button class="btn btn--card" onclick="addToCart({{$p->id}})">
                        <span class="btn__label">Ajouter au panier</span><img class="btn__img" src="{{ url('/')}}/addcart.png" />
                  </button>
                </div>
              @endif
            @endforeach
          </div>
        </div>
        @else
        <div class="empty">
          <div class="empty__subtitle">No results for your search, please try with another term.</div>
        </div>
        @endif
      </div>
    </div>
    @else
    <div class="empty">
      <div class="empty__subtitle">cherchez des produits</div>
    </div>
    @endif
  </div>
</div>
@endsection