@extends('site.index')
@section('meta_title', 'Questions fréquentes')
@section('org_title', 'Questions fréquentes')
@section('content')

<div class="jumbotron">
    <div class="container">
    <h1 class="jumbotron__title"><ins>Questions</ins>fréquentes
    </h1>
    </div>
</div>


<div class="container">
    @foreach($faqs as $faq)
    <div class="faq__item" data-drawer-container="">
      <h3 class="faq__header" data-drawer-header="">{{$faq->name}}</h3>
      
      <div class="faq__content" data-drawer-content="">
        <p>{{$faq->content}}</p>
      </div>
      
    </div>
    @endforeach
</div>

<br><br><br>

@endsection