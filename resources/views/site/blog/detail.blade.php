@extends('site.index')
@section('meta_title', $blog->titre)
@section('meta_description', $blog->titre)
@section('org_title', $blog->titre)
@section('org_description', $blog->titre)
@section('org_image',  "https://algovita.tn/".$blog->image)
@section('content')

<div class="jumbotron">
    <div class="container">
      <h1 class="jumbotron__title"><ins>{{$blog->titre}}</ins>
      </h1>
    </div>
  </div>


  <div class="rte">
    <div class="container container--mini" style="font-weight:400;">
      <img
        src="{{url('/')}}/{{$blog->image}}"
        alt="{{$blog->titre}}">
        {!! $blog->description !!}
      
    </div>
  </div>



@endsection