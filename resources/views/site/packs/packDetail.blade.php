@extends('site.index')
@section('meta_title', $pack->meta_title)
@section('meta_description', $pack->meta_description)
@section('org_title', $pack->meta_title)
@section('org_description', $pack->meta_description)
@section('org_image',  "https://algovita.tn/".$pack->image)
@section('content')

<div class="product product--template" data-section-id="" data-section-type="product" data-enable-history-state="true">

  <div class="container">

    <div class="product__main">
      <div class="product__gallery product__gallery--single">
        <div class="product__gallery-slides">
          <div class="product__gallery-slides-inner">
            @if($pack->image != null)
            <a class="product__gallery-slides-item active" href="{{url('/')}}/{{$pack->image}}" data-slide-id="10899214204993" data-fancybox="ak-secure-dm"
              data-thumb="{{url('/')}}/{{$pack->image}}"><img src="{{url('/')}}/{{$pack->image}}"
                data-src="{{url('/')}}/{{$pack->image}}" data-widths="[600, 1200]" data-ratio="container"
                data-sizes="auto" class="lazyload" alt="{{$pack->name}}"/>
            </a>
            @else
             <a class="product__gallery-slides-item active" href="{{url('/')}}/images/empty-image-250X250.png" data-slide-id="10899214204993" data-fancybox="ak-secure-dm"
              data-thumb="{{url('/')}}/images/empty-image-250X250.png">
               <img src="{{url('/')}}/images/empty-image-250X250.png"
                data-src="{{url('/')}}/images/empty-image-250X250.png" data-widths="[600, 1200]" data-ratio="container"
                data-sizes="auto" class="lazyload" alt="{{$pack->name}}"/>
            </a>
            @endif
          </div>
        </div>
      </div>
      <div class="product__sidebar">
        <div class="product__heading">
          <h1 class="product__title">{{$pack->name}}</h1>
          <div class="product__subtitle">
          </div>
          <a class="stamped-product-reviews-badge stamped-main-badge" data-id="3494449545281"
            data-product-sku="ak-secure-dm" href="{{ url('/')}}/packs-coffrets"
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
                aria-label="5 reviews" data-version="2" data-version="2">Packs & Coffrets</span></span>
          </a>
          <br>
          <h2>Description</h2>
          <p style="font-weight: 100;">{!!$pack->description!!}</p>
        </div>
        <div class="product__variants">
          @if($pack->discountPrice != null)
          <div class="product__prices">
            <span class="product__prices-oldprice">
              <span class=mw-price>{{$pack->price}} DT</span>
            </span>
            <span class="product__prices-price">
              <span class=mw-price>{{$pack->discountPrice}} DT</span>
            </span>
            <br>
            <span class="product__prices-price" style="color: gray;font-style: italic;">
               <span class=mw-price>{{$info->name_specialprice}} {{$pack->specialPriceDiscount}}<span style="color:red;font-size: 20px;px">*</span> DT</span>
            </span>
          </div>
          @else
          <span class="product__prices-price">
            <span class=mw-price>{{$pack->price}} DT</span>
          </span>
          <br>
          <span class="product__prices-price" style="color: gray;font-style: italic;">
            <span class=mw-price>{{$info->name_specialprice}} {{$pack->specialPrice}}<span style="color:red;font-size: 20px;px">*</span> DT</span>
          </span>
          @endif
        </div>
        <div class="product__actions">
          <div class="product__quantity-switcher">
            <div class="product__quantity-switcher-action disabled" data-quantity-action="-1">-</div>
            <div class="product__quantity-switcher-value" data-quantity-value="1" id="{{$pack->id}}">1</div>
            <div class="product__quantity-switcher-action" data-quantity-action="+1">+</div>
            <div class="product__outofstock">disponible</div>
          </div>
          <div class="product__button">
            <button class="btn btn--secondary btn--block @if($pack->hidden == 1) btn--disabled @endif" onclick="addItemPackToCart({{$pack->id}})" @if($pack->hidden == 1) disabled @endif>
              <span class="btn__label"> Ajouter au panier </span>
            </button>
          </div>
          <div id="esc-oos-form"></div>
        </div>
      </div>

    </div>
    <div class="product__content">
        <div class="product__resume">
          <p>Pack & coffrets:<p>
         <ul>
         </ul>
        </div>
        <div class="product__tab expanded" data-drawer-container>
          <h2 class="product__tab-header" data-drawer-header style="border-radius: unset;">Composition</h2>
          <div class="product__tab-content" data-drawer-content>
            <p data-mce-fragment="1">
              @if($pack->products->count() > 0)
                <ul>
                    @foreach ($pack->products as $product)
                    <li>
                     <span>{{$loop->index + 1 }} {{$product->name}}</span>
                    </li>
                    @endforeach
                </ul>
              @else
               Aucun produit trouvé !
              @endif

            </p>
          </div>
        </div>
        
      </div>
      @if($pack->image != null)
      <div class="product__push product__push--video">
        <div class="product__push-background lazyload" data-bg="{{ url('/')}}/{{$product->image}}"></div>
        <div class="product__push-inner">
        </div>
      </div>
      @else
      <div class="product__push product__push--video">
        <div class="product__push-background lazyload" data-bg="{{url('/')}}/images/empty-image-250X250.png"></div>
        <div class="product__push-inner">
        </div>
      </div>
      @endif
  </div>
  <div class="product__banner">
    <button class="btn btn--secondary btn--block @if($pack->hidden == 1) btn--disabled @endif" onclick="addItemPackToCart({{$pack->id}})" @if($pack->hidden == 1) disabled @endif>
      <span class="btn__label">
        <span class="btn__label-price">
          @if($pack->discountPrice != null)
          <span class=mw-price>{{$pack->discountPrice}} DT</span>
          @else
          <span class=mw-price>{{$pack->price}} DT</span>
          @endif
        </span>
        Ajouter au panier
      </span></button>
    <div class="product__banner-message">
      {{$pack->name}}
    </div>
  </div>
</div>

<div class="section section--products">
  <div class="container">
    <div class="section__header">
      <h2 class="section__title"><ins>Nos</ins> Packs & Coffrets
      </h2>
    </div>
    @if($packs->count() > 0)
    <div class="container">

      <div class="products__wrapper">
        @foreach($packs as $p)
            <div class="product product--teaser">
              <a href="{{ url('/')}}/packs-coffrets/{{$p->model}}" title="{{$p->name}}">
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
                <div class="product__banner">

                </div>
              </div>
              </a>
              <div class="product__data">
                <h3 class="product__title">{{\Illuminate\Support\Str::limit($p->name, $limit = 70, $end = '...')}}</h3>
                <div class="product__subtitle">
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
              
              <button class="btn btn--card" onclick="addToCartPack({{$p->id}}) @if($p->hidden == 1) btn--disabled @endif" @if($p->hidden == 1) disabled @endif>
                    <span class="btn__label">Ajouter au panier</span><img class="btn__img" src="{{ url('/')}}/addcart.png" />
              </button>
            </div>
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