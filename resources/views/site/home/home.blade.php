@extends('site.home.index')

@section('content')

<!-- begin slider-->
<div id="shopify-section-home-hero" class="shopify-section shopify-section--hero">
  <div class="hero">
    @if($slider->image!= NULL && $slider->video == NULL)
    <div class="hero__background-mobile lazyload" data-bgset="{{url('/')}}/{{$slider->image}}" data-sizes="auto">
      <div class="hero__background-mobile-poor" style="background-image: url('{{url('/')}}/{{$slider->image}}');">
      </div>

    </div>
    <div class="hero__background lazyload" data-bgset="{{url('/')}}/{{$slider->image}}" data-sizes="auto">
      <div class="hero__background-poor" style="background-image: url('{{url('/')}}/{{$slider->image}}');">
      </div>
    </div>
    @elseif($slider->image == NULL && $slider->video != NULL)
    <div class="hero__video hero__video--mobile">
      <video autoplay loop muted playsinline>
        <source type="video/mp4" src="{{url('/')}}/{{$slider->video}}" />
      </video>
    </div>
    <div class="hero__video">
      <video autoplay loop muted playsinline>
        <source type="video/mp4" src="{{url('/')}}/{{$slider->video}}" />
      </video>
    </div>
    @endif

    <div class="hero__content">
      <div class="hero__inner">
        <div class="hero__subtitle"><br><br><br><br><br><br><br><br><br><br><br><br>
       </div>
        <div class="hero__footer">
          <a class="hero__link" href="{{$slider->link}}" title="Je découvre">Je découvre</a>
        </div>
      </div>
    </div>
  </div>

</div>
<!-- end slider-->

<!-- begin best seller -->
<div id="shopify-section-160803197007423489" class="shopify-section shopify-section--highlight">
  <div class="section section--highlight" data-section-id="160803197007423489" data-section-type="160803197007423489"
    data-section-viewed="0">
    <div class="container">
      <div class="section__article">

        <div class="section__article-content">
          <h2 class="section__article-title"><ins>Nos Best-Sellers</ins>
          </h2>
        </div>
      </div>
      <div class="section__content">
        <div class="products__wrapper">
          @foreach($products as $product)
            <div class="product product--teaser">
              <a href="{{ url('/')}}/best-seller/{{$product->model}}" title="{{$product->name}}">
              @if($product->discount != null)
              <span class="product__sticker" style="color: #9238ff;">-{{$product->discount}}%</span>
              @endif
              <div class="product__image">
                <img
                  src="{{ url('/')}}/{{$product->image}}"
                  data-src="{{ url('/')}}/{{$product->image}}"
                  data-widths="[240, 480]" data-ratio="container" data-sizes="auto"
                  class="lazyload product__image-regular" alt="{{$product->name}}" />
                @if($product->couverture != null)
                <img
                  src="{{ url('/')}}/{{$product->couverture}}"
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
          @endforeach


        </div>
      </div>

    </div>
  </div>


</div>
<!--end best seller -->
<!-- begin algo sens game -->
<div id="shopify-section-165841818104e10ab2" class="shopify-section shopify-section--highlight">
  <div class="section section--highlight" data-section-id="165841818104e10ab2" data-section-type="165841818104e10ab2"
    data-section-viewed="0">
    <div class="container">
      <div class="section__article">

        <div class="section__article-media">
          <div class="section__article-image lazyload" data-bgset="{{ url('/')}}/{{$gammeToshow->image}}"
            data-sizes="auto">
            <div class="section__article-image-poor"
              style="background-image: url('cdn.shopify.com/s/files/1/0068/0932/1537/files/GelMoussant_1_1x1_crop_center61dd.png?v=1658420792');">
            </div>
          </div>
        </div>

        <div class="section__article-content">
          <h2 class="section__article-title"><ins>{{$gammeToshow->name}}</ins>
          </h2>

          <div class="section__article-subtitle">{{$gammeToshow->description}}</div>


          <a class="section__article-link" href="{{ url('/')}}/gammes/{{$gammeToshow->categorie->name}}/{{$gammeToshow->name}}" title="Découvrir la gamme">Découvrir la gamme</a>

        </div>
      </div>


      <div class="section__content">
        <div class="products__wrapper">

          @foreach($mygammes as $mygamme)
            <div class="product product--teaser">
              <a href="{{ url('/')}}/gammes/{{$gammeToshow->categorie->model}}/{{$mygamme->gamme->model}}/{{$mygamme->model}}" title="{{$mygamme->name}}">
              @if($mygamme->discount != null)
              <span class="product__sticker" style="color: #9238ff;">-{{$mygamme->discount}}%</span>
              @endif
              <div class="product__image">
                <img
                  src="{{ url('/')}}/{{$mygamme->image}}"
                  data-src="{{ url('/')}}/{{$mygamme->image}}"
                  data-widths="[240, 480]" data-ratio="container" data-sizes="auto"
                  class="lazyload product__image-regular" alt="{{$mygamme->name}}" />
                @if($mygamme->couverture != null)
                 <img
                  src="{{ url('/')}}/{{$mygamme->couverture}}"
                  data-src="{{ url('/')}}/{{$mygamme->couverture}}"
                  data-widths="[240, 480]" data-ratio="container" data-sizes="auto"
                  class="lazyload product__image-hover" alt="{{$mygamme->name}}" />
                @endif  
                <div class="product__banner">

                </div>
              </div>
              </a>
              <div class="product__data">
                <h3 class="product__title">{{\Illuminate\Support\Str::limit($mygamme->name, $limit = 53, $end = '...')}}</h3>
                <div class="product__subtitle">
                {{$mygamme->function}}
                </div>
                @if($mygamme->discountPrice != null)
                <div class="product__prices">
                  <span class="product__prices-oldprice">
                    <span class=mw-price>{{$mygamme->price}} DT</span>
                  </span>
                  <span class="product__prices-price">
                    <span class=mw-price>{{$mygamme->discountPrice}} DT</span>
                  </span>
                </div>
                @else
                  <span class="product__prices-price">
                    <span class=mw-price>{{$mygamme->price}} DT</span>
                  </span>
                  <br>
                @endif    
                @if($mygamme->categorie_id != 3 && $mygamme->categorie_id != null) 
                  @if($mygamme->discountPrice != null) 
                    <span class="product__prices-price" style="color: gray;font-style: italic;">
                     <span class=mw-price>{{ $info->name_specialprice }}</span>
                     <span class=mw-price>{{ $mygamme->specialPriceDiscount }}<span style="color:red;font-size: 20px;px">*</span> DT  -  {{ $mygamme->vipPriceDiscount }}<spam style="color:red;font-size: 20px;px">*</spam> DT
                    </span>
                  @else
                    <span class="product__prices-price" style="color: gray;font-style: italic;">
                      <span class=mw-price>{{ $info->name_specialprice }}</span>
                      <span class=mw-price>{{ $mygamme->specialPrice }}<span style="color:red;font-size: 20px;px">*</span> DT  -  {{ $mygamme->vipPrice }}<spam style="color:red;font-size: 20px;px">*</spam> DT
                    </span>
                  @endif
                @else
                  @if($mygamme->discountPrice != null) 
                  <span class="product__prices-price" style="color: gray;font-style: italic;">
                     <span class=mw-price>{{$info->name_specialprice}} {{ $mygamme->specialPriceDiscount }}<span style="color:red;font-size: 20px;px">*</span> DT</span>
                    </span> 
                  @else 
                    <span class="product__prices-price" style="color: gray;font-style: italic;">
                     <span class=mw-price>{{$info->name_specialprice}} {{ $mygamme->specialPrice }}<span style="color:red;font-size: 20px;px">*</span> DT</span>
                    </span> 
                  @endif    
                @endif 
              </div>
              
              <button class="btn btn--card" onclick="addToCart({{$mygamme->id}})">
                    <span class="btn__label">Ajouter au panier</span><img class="btn__img" src="{{ url('/')}}/addcart.png" />
              </button>
            </div>
           
          @endforeach

        </div>

      </div>
           
    </div>
  </div>


</div>
<!-- end sens game -->
<!-- begin Banner -->
<div id="shopify-section-1602662907fcfe8cb7" class="shopify-section shopify-section--fullvisual">
  <div class="section section--fullvisual" data-section-id="1602662907fcfe8cb7" data-section-type="1602662907fcfe8cb7">
    <div class="section__background lazyload" data-bgset="{{url('/')}}/{{$bannerone->image}}" data-sizes="auto">
      <div class="section__background-poor" style="background-image: url('{{ asset($bannerone->image)}}');">
      </div>
    </div>
    <div class="section__content">
      <div class="section__content-inner">

        <h3 class="section__title" style=";color:rgb(232, 137, 115)"><ins>{{$bannerone->titre}}</ins>
        </h3>


        <div class="section__subtitle">{!! $bannerone->description !!}</div>


        <a class="section__link" href="{{$bannerone->link}}" title="{{$bannerone->btntext}}">{{$bannerone->btntext}}</a>

      </div>
    </div>

  </div>


</div>
<!-- end Banner -->
<!-- begin Diagnostic   de peau-->
<div id="shopify-section-1550138197133" class="shopify-section shopify-section--carousel">
  <div class="section section--carousel" data-section-id="1550138197133" data-section-type="1550138197133">

    <div class="section__header">
      <div class="container">
        <div class="section__title"><ins>Diagnostic</ins> de peau
        </div>
        <div class="section__header-actions">
          <span class="section__header-action" data-action="prev">
            <span class="icon-arrow-left"></span>
          </span>
          <span class="section__header-action" data-action="next">
            <span class="icon-arrow-right"></span>
          </span>
        </div>
      </div>
    </div>


    <div class="section__content owl-carousel owl-theme">
      @foreach($skintypes as $skintype )
      <a class="item section__block" href="{{url('/')}}/skintypes/{{$skintype->model}}">
        <div class="section__block-outer">
          <div class="section__block-inner">
            <h2 class="section__block-title">{{$skintype->name}}</h2>
            <div class="section__block-drawer">

              <div class="section__block-text">{!!$skintype->description!!}</div>


              <span class="section__block-link">En savoir plus</span>

            </div>
          </div>
          <div class="section__block-background lazyload" data-bgset="{{url('/')}}/{{$skintype->image}}"
            data-sizes="auto">
            <div class="section__block-background-poor"
              style="background-image: url('{{url('/')}}/{{$skintype->image}}');">
            </div>
          </div><span class="section__block-bracket section__block-bracket--opener" style="color: #f17a34;"></span>
          <span class="section__block-bracket section__block-bracket--closer" style="color: #f17a34;"></span>
        </div>
      </a>
      @endforeach
    </div>


  </div>


</div>
<!-- end Diagnostic   de peau-->
<!-- newsletter -->
<div id="shopify-section-newsletter" class="shopify-section shopify-section--newsletter">
  <div class="section section--newsletter" data-section-id="newsletter" data-section-type="newsletter">
    <div class="container">

      <div class="section__article">

        <div class="section__article-media">
          <div class="section__article-image lazyload"
            data-bgset="{{url('/')}}/{{$bannertow->image}}"
            data-sizes="auto">
            <div class="section__article-image-poor"
              style="background-image: url('https://media-private.canva.com/hm424/MAFE_vhm424/1/s2.jpg?X-Amz-Algorithm=AWS4-HMAC-SHA256&X-Amz-Credential=AKIAJWF6QO3UH4PAAJ6Q%2F20220914%2Fus-east-1%2Fs3%2Faws4_request&X-Amz-Date=20220914T215903Z&X-Amz-Expires=43378&X-Amz-Signature=265a887b61842c3f8aaa536b52897e196456760bcaefda933f7897593b1e16d6&X-Amz-SignedHeaders=host&response-expires=Thu%2C%2015%20Sep%202022%2010%3A02%3A01%20GMT');">
            </div>
          </div>
        </div>

        <div class="section__article-content">
          <div class="section__article-title">
            <ins>Avis client</ins>

          </div>

          <div class="section__article-subtitle">
            ✨N'hesitez pas a nous laisser un avis ✨
          </div>
          @foreach (['error', 'warning', 'success', 'info'] as $message)
            @if(Session::has($message))
                <div class="alert alert-{{ $message }} fade in alert-dismissible" style="margin-top:18px;">
                  <a href="#" class="close" data-dismiss="alert" aria-label="close" title="close">×</a>
                  <strong>{{ $message }}!</strong> {{ Session::get($message) }}
                </div>
            @endif
         @endforeach
          <form method="post" action="{{ route('create-comment') }}" class="form section__form">
            @csrf
              <div class="section__form-group">
              <input type="text" name="name" placeholder="Votre nom et prenom" required />
              </div>
              <div class="section__form-group">  
                <input type="email" name="email" placeholder="Votre adresse e-mail" required />
              </div>
              <div class="section__form-group">
                <input type="text" name="content" placeholder="Votre commentaire" required />
                <button type="submit" class="btn btn--secondary btn--block btn--small">Ok</button>
              </div>
              
            </div>
          </form>
        </div>
      </div>

      <div class="section__background">
      
      </div>

    </div>
  </div>


</div>
<!--end newsletter -->

@endsection