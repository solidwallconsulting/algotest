@extends('site.home.index')
@section('meta_title', $categorie->meta_title)
@section('meta_description', $categorie->meta_description)
@section('org_title', $categorie->meta_title)
@section('org_description', $categorie->meta_description)
@section('org_image',  "https://algovita.tn/".$categorie->image)
@section('content')
<div class="hero">
    <div class="hero__background lazyload"
      data-bgset="{{ url('/')}}/{{$categorie->image}}"
      data-sizes="auto">
      <div class="hero__background-poor"
        style="background-image: url('{{ url('/')}}/{{$categorie->image}}');">
      </div>
    </div>
    <div class="hero__content">
      <div class="hero__inner">
        <h1 class="hero__title"><ins>La Gamme</ins> {{$categorie->name}}
        </h1>
      </div>
    </div>
  </div>
  <div class="collection__intro">
    <div class="container container--mini">
    {!! $categorie->description !!}
    </div>
  </div>

  <div class="section section--collections">
    <div class="container container--large">
      <div class="collections__wrapper">

        @foreach($categorie->gammes as $gamme)
         @if($gamme->hidden != 1)
        <div class="collection__teaser">
          <a class="collection__inner" href="{{ url('/')}}/gammes/{{$categorie->model}}/{{$gamme->model}}">
            <div class="collection__content">
              <div class="collection__title">{{$gamme->name}}
              </div>
              <div class="collection__subtitle">
              {{$gamme->function}}</div>

              <div class="collection__link">Découvrir la gamme</div>
            </div>

            <div class="collection__background lazyload"
              data-bgset="{{url('/')}}/{{$gamme->image}}"
              data-sizes="auto">
              <div class="collection__background-poor"
                style="background-image: url('{{ url('/')}}/cdn.shopify.com/s/files/1/0068/0932/1537/collections/SVR_ins_14111411_2_1x1_crop_center4e5a.png?v=1641923254');">
              </div>
            </div>
            <span class="collection__bracket collection__bracket--opener" style="color: #ffc0ce;"></span>
            <span class="collection__bracket collection__bracket--closer" style="color: #ffc0ce;"></span>
          </a>
        </div>
         @endif
        @endforeach
       

      </div>
    </div>
  </div>


@endsection