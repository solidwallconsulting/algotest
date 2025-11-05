@extends('site.webview.index')
@section('content')

<div class="jumbotron">
    <div class="container">
      <h1 class="jumbotron__title"><ins>{{$article->titre}}</ins>
      </h1>
    </div>
  </div>


  <div class="rte">
    <div class="container container--mini">
      <img
        src="{{url('/')}}/{{$article->image}}"
        alt="{{$article->titre}}">
        {!! $article->description !!}
    </div>
  </div>



@endsection