@extends('site.home.index')
@section('meta_title', $page->name)
@section('org_title', $page->name)
@section('org_image',  "https://algovita.tn/".$page->image)
@section('content')

<div class="hero">
  <div class="hero__background lazyload" data-bgset="{{ url('/')}}/{{$page->image}}" data-sizes="auto">
    <div class="hero__background-poor" style="background-image: url('{{ url('/')}}/{{$page->image}}');">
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
  <div class="container container--mini" style="font-weight:400px;">
    {!! $page->content !!}
  </div>
</div>
<br>
<br>
@endsection