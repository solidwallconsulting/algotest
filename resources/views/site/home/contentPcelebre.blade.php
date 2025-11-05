@extends('site.home.index')
@section('content')

  <div class="hero">
    <div class="hero__background lazyload"
      data-bgset="{{ url('/')}}/{{$protocole->image}}"
      data-sizes="auto">
      <div class="hero__background-poor"
        style="background-image: url('{{ url('/')}}/{{$protocole->image}}');">
      </div>
    </div>
    <div class="hero__content">
      <div class="hero__inner">
        <h1 class="hero__title"><ins>{{$protocole->name}}</ins>
        </h1>
      </div>
    </div>
  </div>
  <div class="collection__intro">
    <div class="container container--mini">
    {!! $protocole->content !!}
    </div>
  </div>

  <div class="section section--collections">
    <div class="container container--large">
      <div class="collections__wrapper">

        @foreach($videos as $video)
        <div class="collection__teaser">
          <a class="collection__inner" data-fancybox="video-gallery" href="{{$video->link}}">
            <div class="collection__content">
              <div class="collection__title">{{$video->name}}
              </div>
              <div class="collection__subtitle">
               {{$video->description}}</div>
              <div class="collection__link">Découvrir ce protocole</div>
            </div>

            <div class="collection__background lazyload"
              data-bgset="{{url('/')}}/{{$video->image}}"
              data-sizes="auto">
              <div class="collection__background-poor"
                style="background-image: url('{{ url('/')}}/cdn.shopify.com/s/files/1/0068/0932/1537/collections/SVR_ins_14111411_2_1x1_crop_center4e5a.png?v=1641923254');">
              </div>
            </div>
          </a>
        </div>
        @endforeach
      </div>
    </div>
  </div>


@endsection