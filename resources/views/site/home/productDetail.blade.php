@extends('site.index')
@section('meta_title', $product->meta_title)
@section('meta_description', $product->meta_description)
@section('org_title', $product->meta_title)
@section('org_description', $product->meta_description)
@section('org_image',  "https://algovita.tn/".$product->image)
@section('content')

<div class="product product--template" data-section-id="" data-section-type="product" data-enable-history-state="true">

  <div class="container">

    <div class="product__main">
      <div class="product__gallery product__gallery--single">
        <div class="product__gallery-slides">
          <div class="product__gallery-slides-inner">
            @if($product->image != null)
            <a class="product__gallery-slides-item active" href="{{url('/')}}/{{$product->image}}" data-slide-id="10899214204993" data-fancybox="ak-secure-dm"
              data-thumb="{{url('/')}}/{{$product->image}}"><img src="{{url('/')}}/{{$product->image}}"
                data-src="{{url('/')}}/{{$product->image}}" data-widths="[600, 1200]" data-ratio="container"
                data-sizes="auto" class="lazyload" alt="{{$product->name}}"/>
            </a>
            @else
             <a class="product__gallery-slides-item active" href="{{url('/')}}/images/empty-image-250X250.png" data-slide-id="10899214204993" data-fancybox="ak-secure-dm"
              data-thumb="{{url('/')}}/images/empty-image-250X250.png">
               <img src="{{url('/')}}/images/empty-image-250X250.png"
                data-src="{{url('/')}}/images/empty-image-250X250.png" data-widths="[600, 1200]" data-ratio="container"
                data-sizes="auto" class="lazyload" alt="{{$product->name}}"/>
            </a>
            @endif
          </div>
        </div>
      </div>
      <div class="product__sidebar">
        <div class="product__heading">
          <h1 class="product__title">{{$product->name}}</h1>
          <div class="product__subtitle"> {{$product->function}}
          </div>
          @if($product->gamme_id != NULL)
           @if($product->categorie_id != NULL)
          <a class="stamped-product-reviews-badge stamped-main-badge" data-id="3494449545281"
            data-product-sku="ak-secure-dm" href="{{ url('/')}}/gammes/{{$product->categorie->name}}/{{$product->gamme->name}}"
            data-modal-open="modal-reviews-ak-secure-dm"><span class="stamped-badge" data-rating="4.8" data-lang="fr"
              aria-label="Rated 4,8 out of 5 stars 5reviews">
              <span class="stamped-starrating stamped-badge-starrating" aria-hidden="false"><i
                  class="stamped-fa stamped-fa-star" style="color:#4a4a4a !important;" aria-hidden="false"></i><i
                  class="stamped-fa stamped-fa-star" style="color:#4a4a4a !important;" aria-hidden="false"></i><i
                  class="stamped-fa stamped-fa-star" style="color:#4a4a4a !important;" aria-hidden="false"></i><i
                  class="stamped-fa stamped-fa-star" style="color:#4a4a4a !important;" aria-hidden="false"></i><i
                  class="stamped-fa stamped-fa-star" style="color:#4a4a4a !important;" aria-hidden="true"></i>
              </span>
              <span class="stamped-badge-caption" data-reviews="5" data-rating="4,8" data-label="Avis"
                aria-label="5 reviews" data-version="2" data-version="2">{{$product->gamme->name}}</span></span>
          </a>
          @else
          <a class="stamped-product-reviews-badge stamped-main-badge" data-id="3494449545281"
            data-product-sku="ak-secure-dm" href=""
            data-modal-open="modal-reviews-ak-secure-dm">
            <span class="stamped-badge" data-rating="4.8" data-lang="fr" aria-label="Rated 4,8 out of 5 stars 5reviews">
              <span class="stamped-starrating stamped-badge-starrating" aria-hidden="false"><i
                  class="stamped-fa stamped-fa-star" style="color:#4a4a4a !important;" aria-hidden="false"></i><i
                  class="stamped-fa stamped-fa-star" style="color:#4a4a4a !important;" aria-hidden="false"></i><i
                  class="stamped-fa stamped-fa-star" style="color:#4a4a4a !important;" aria-hidden="false"></i><i
                  class="stamped-fa stamped-fa-star" style="color:#4a4a4a !important;" aria-hidden="false"></i><i
                  class="stamped-fa stamped-fa-star" style="color:#4a4a4a !important;" aria-hidden="true"></i>
              </span>
              <span class="stamped-badge-caption" data-reviews="5" data-rating="4,8" data-label="Avis" aria-label="5 reviews" data-version="2" data-version="2">{{$product->gamme->name}}</span>
            </span>
          </a>
          @endif
          @endif
          <br>
          <h2>Description</h2>
          <p style="font-weight: 100;">{{$product->description}}</p>
        </div>
        <div class="product__variants">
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
          @endif
        </div>
        <div class="product__actions">
          <div class="product__quantity-switcher">
            <div class="product__quantity-switcher-action disabled" data-quantity-action="-1">-</div>
            <div class="product__quantity-switcher-value" data-quantity-value="1" id="{{$product->id}}">1</div>
            <div class="product__quantity-switcher-action" data-quantity-action="+1">+</div>
            <div class="product__outofstock">disponible</div>
          </div>
          <div class="product__button">
            @if($product->categorie_id != NULL)
            <button class="btn btn--secondary btn--block @if($product->hidden == 1) btn--disabled @endif" onclick="addItemToCart({{$product->id}})" @if($product->hidden == 1) disabled @endif>
                @if($product->categorie_id && $product->categorie->name == "BIOACTIVE")
                   Réserver
                @else
                  Ajouter au panier
                @endif
            </button>
            @else
            <button class="btn btn--secondary btn--block @if($product->hidden == 1) btn--disabled @endif" onclick="addItemToCart({{$product->id}})" @if($product->hidden == 1) disabled @endif>
              <span class="btn__label">Ajouter au panier</span>
            </button>
            @endif
          </div>
          <div id="esc-oos-form"></div>
        </div>
      </div>

    </div>
    <div class="product__content">
        <div class="product__resume">
        </div>
        <div class="product__tab expanded" data-drawer-container>
          <h2 class="product__tab-header" data-drawer-header style="border-radius: unset;">Conseil d'Utilisation</h2>
          <div class="product__tab-content" data-drawer-content>
            <p data-mce-fragment="1">
              {{$product->usageTips}}
            </p>
          </div>
        </div>
        <div class="product__tab" data-drawer-container>
          <h2 class="product__tab-header" data-drawer-header style="border-radius: unset;">Composition INCI</h2>
          <div class="product__tab-content" data-drawer-content>
            <p>
              <ul>
                {!! $product->ingredients !!}
              </ul>
            </p>
          </div>
        </div>
      </div>
      @if($product->couverture != null)
      <div class="product__push product__push--video">
        <div class="product__push-background lazyload" data-bg="{{ url('/')}}/{{$product->couverture}}"></div>
        <div class="product__push-inner">
          @if($product->video != null)
          <a class="product__push-video" data-fancybox href="#video-algovita-product">
            <span class="icon-play-video"></span>
          </a>
          <div class="video video--is-paused" id="video-algovita-product">
            <video id="video-algovita-product-player" width="600" height="600"
              poster="{{ url('/')}}/{{$product->couverture}}" preload
              playsinline>
              <source
                src="{{ url('/')}}/{{$product->video}}"
                type="video/mp4" />
            </video>
          </div>
          @endif
        </div>
      </div>
      @endif
  </div>
  <div class="product__banner">
    <button class="btn btn--secondary btn--block @if($product->hidden == 1) btn--disabled @endif" onclick="addItemToCart({{$product->id}})" @if($product->hidden == 1) disabled @endif>
    <span class="btn__label">
        <span class="btn__label-price">
          @if($product->discountPrice != null)
          <span class=mw-price>{{$product->discountPrice}} DT</span>
          @else
          <span class=mw-price>{{$product->price}} DT</span>
          @endif
        </span>
        Ajouter au panier
      </span>
      </button>
    <div class="product__banner-message">
    {{$product->name}}
    </div>
  </div>





</div>

<div class="section section--products">
  <div class="container">
    <div class="section__header">
      <h2 class="section__title"><ins>Produits</ins> complémentaires
      </h2>
    </div>
    @if($products->count() > 0)
    <div class="container">

      <div class="products__wrapper">
        @foreach($products as $p)
          @if($p->hidden == 0)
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
                <span class="product__prices-price" style="color: gray;font-style: italic;">
                  <span class=mw-price>{{$info->name_specialprice}} {{$p->specialPrice}}<span style="color:red;font-size: 20px;px">*</span> DT</span>
                </span>
              </div>
              
              <button class="btn btn--card @if($p->hidden == 1) btn--disabled @endif" onclick="addToCart({{$p->id}})" @if($p->hidden == 1) disabled @endif>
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
                <span class="product__prices-price" style="color: gray;font-style: italic;">
                  <span class=mw-price>{{$info->name_specialprice}} {{$p->specialPrice}}<span style="color:red;font-size: 20px;px">*</span> DT</span>
                </span>
              </div>
              
              <button class="btn btn--card @if($p->hidden == 1) btn--disabled @endif" onclick="addToCart({{$p->id}})" @if($p->hidden == 1) disabled @endif>
                    <span class="btn__label">Ajouter au panier</span><img class="btn__img" src="{{ url('/')}}/addcart.png" />
              </button>
            </div>
          @endif
          @endif
        @endforeach
      </div>
    </div>
    @else
    <div class="collection__intro">
      <div class="container container--mini">
        <div class="empty">
          <div class="empty__subtitle">Aucun résultat pour votre recherche.</div>
        </div>
      </div>
    </div>
    @endif
  </div>
</div>
@endsection