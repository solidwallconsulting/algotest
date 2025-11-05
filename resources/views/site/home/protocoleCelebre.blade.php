@extends('site.home.index')
@section('content')

  <div class="hero">
    <div class="hero__background lazyload"
      data-bgset="{{ url('/')}}/{{$page->image}}"
      data-sizes="auto">
      <div class="hero__background-poor"
        style="background-image: url('{{ url('/')}}/{{$page->image}}');">
      </div>
    </div>
    <div class="hero__content">
      <div class="hero__inner">
        <h1 class="hero__title"><ins>{{$page->name}}</ins>
        </h1>
      </div>
    </div>
  </div>
  <div class="collection__intro">
    <div class="container container--mini">
    {!! $page->content !!}
    </div>
  </div>

  <div class="section section--collections">
    <div class="container container--large">
      <div class="collections__wrapper">
        @foreach($protocoles as $protocole)
        <div class="collection__teaser">
          <a class="collection__inner" href="{{ url('/')}}/protocole-célèbre/{{$protocole->name}}">
            <div class="collection__content">
              <div class="collection__title">{{$protocole->name}}
              </div>
              <div class="collection__subtitle">
              {!! $protocole->content !!}</div>

              <div class="collection__link">Découvrir le protocole</div>
            </div>

            <div class="collection__background lazyload"
              data-bgset="{{url('/')}}/{{$protocole->image}}"
              data-sizes="auto">
              <div class="collection__background-poor"
                style="background-image: url('{{ url('/')}}/cdn.shopify.com/s/files/1/0068/0932/1537/collections/SVR_ins_14111411_2_1x1_crop_center4e5a.png?v=1641923254');">
              </div>
            </div>
            <span class="collection__bracket collection__bracket--opener" style="color: #ffc0ce;"></span>
            <span class="collection__bracket collection__bracket--closer" style="color: #ffc0ce;"></span>
          </a>
        </div>
        @endforeach
      </div>
    </div>
  </div>


@endsection