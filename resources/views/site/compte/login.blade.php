@extends('site.index')
@section('content')

<div class="jumbotron">
  <div class="container"><h1 class="jumbotron__title"><ins>Se</ins> connecter
</h1></div>
</div>
<div class="container container--mini">
  <div class="login">

    <div class="form form--parsley form--login">
       @foreach (['error', 'warning', 'success', 'info'] as $message)
            @if(Session::has($message))
                <div class="alert alert-{{ $message }} fade in alert-dismissible" style="margin-top:18px;">
                  <a href="#" class="close" data-dismiss="alert" aria-label="close" title="close">×</a>
                  <strong>{{ $message }}!</strong> {{ Session::get($message) }}
                </div>
            @endif
        @endforeach
      <form method="post" action="{{ route('user.login') }}">
        @csrf
        <div class="form__field form__field--floatinglabel">
         <label for="CustomerPhone">Téléphone</label>
         @if(Session::has('tel'))
         <input type="tel" name="phone" id="CustomerPhone" class="" placeholder="Téléphone" value="{{ Session::get('tel') }}" pattern="[0-9]{8}" required="">
        @else
         <input type="tel" name="phone" id="CustomerPhone" class="" placeholder="Téléphone" value="" pattern="[0-9]{8}" required="">
         @endif
        </div>
        <div class="form__field form__field--floatinglabel">
         <label for="CustomerPassword">Mot de passe</label>
         <input type="password" name="password" id="CustomerPassword" class="" placeholder="Mot de passe" required="">
        </div>
        <div class="form__field-link">
         <a id="goto-recover-form" href="{{ url('/') }}/user/recover" title="Mot de passe oublié ?">Mot de passe oublié ?</a>
        </div>
        <div class="form__actions">
          <button type="submit" class="btn btn--secondary btn--block">Valider</button>
        </div>
        <div class="form__links">
          <a href="{{ url('/') }}/user/register" title="Create an account">Créer un compte</a>
        </div>
      </form>
    </div>
  </div>
</div>
@endsection