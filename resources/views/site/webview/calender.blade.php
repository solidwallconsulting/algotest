@extends('site.webview.index')
@section('content')

<div class="jumbotron">
  <div class="container">
    <h1 class="jumbotron__title"><ins>Rendez vous</ins> de diagnostic de peau
    </h1>
  </div>
</div>
<div class="container container--mini">
  <div class="container  container--large">
   <!-- Début de widget en ligne Calendly -->
   <div class="calendly-inline-widget" data-url="https://calendly.com/conseillere-algovita/rendez-vous" style="width=100%;height:1000px;"></div>

  </div>
</div>
@endsection
@section('footer-scripts')
<script type="text/javascript" src="https://assets.calendly.com/assets/external/widget.js" async></script>
<!-- Fin de widget en ligne Calendly -->
@endsection