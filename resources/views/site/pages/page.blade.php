@extends('site.index')
@section('meta_title', $page->name)
@section('org_title', $page->name)
@section('org_image',  "https://algovita.tn/".$page->image)
@section('content')

<div class="jumbotron">
    <div class="container">
      <h1 class="jumbotron__title"><ins>{{$page->name}}</ins>
      </h1>
    </div>
  </div>


  <div class="rte">
    <div class="container container--mini" style="font-weight:400;">
      <img
        src="{{url('/')}}/{{$page->image}}"
        alt="{{$page->name}}">
        {!! $page->content !!}
    </div>
    
  </div>



@endsection