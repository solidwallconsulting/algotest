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
  <div class="container container--mini">
    {!! $page->content !!}
  </div>
</div>

<div class="section section--collections">
  <div class="container container--large">
    <div class="collections__wrapper" style="flex-wrap: initial;">

      @foreach($comments as $comment)
      <figure class="snip1533">
        <figcaption>
          <blockquote>
            <p>{{$comment->content}}</p>
          </blockquote>
          <h3>{{$comment->email}}</h3>
          <h4>{{$comment->name}}</h4>
        </figcaption>
      </figure>
      @endforeach
    </div>
  </div>
</div>
<br>
<br>
<br>

@endsection