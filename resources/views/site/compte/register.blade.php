@extends('site.index')
@section('content')

<div class="jumbotron">
    <div class="container">
     <h1 class="jumbotron__title"><ins>Créer</ins> un compte</h1>
    </div>
</div>
<div class="container container--mini">
  <div class="login">
    <div class="form form--register form--parsley">
        @foreach (['error', 'warning', 'success', 'info'] as $message)
            @if(Session::has($message))
                <div class="alert alert-{{ $message }} fade in alert-dismissible" style="margin-top:18px;">
                  <a href="#" class="close" data-dismiss="alert" aria-label="close" title="close">×</a>
                  <strong>{{ $message }}!</strong> {{ Session::get($message) }}
                </div>
            @endif
        @endforeach
      <form  action="{{ route('user.create') }}" method="post">
       @csrf
        <div class="form__field form__field--floatinglabel field--half">
          <label for="FirstName">Prénom</label>
          <input type="text" name="firstname" id="FirstName" placeholder="Prénom" required="" autofocus="">
        </div>
        <div class="form__field form__field--floatinglabel field--half">
          <label for="LastName">Nom</label>
          <input type="text" name="last_name" id="LastName" placeholder="Nom" required="">
        </div>
        <div class="form__field form__field--floatinglabel">
         <label for="CustomerPhone">Téléphone</label>
         <input type="tel" name="phone" id="CustomerPhone" class="" placeholder="Téléphone"  pattern="[0-9]{8}" required="">
        </div>
        <div class="form__field form__field--floatinglabel">
         <label for="CustomerBirthDate">Date de naissance</label>
         <input type="date" name="birthDate" id="CustomerBirthDate" class="" required="">
        </div>
        <div class="form__field form__field--floatinglabel field--half">
          <label for="Adress">Adresse</label>
          <input type="text" name="adress" id="Adress" placeholder="Adresse" required="">
        </div>
        <div class="form__field form__field--floatinglabel">
            <label class="" for="governorate">Gouvernorate</label>
            <select name="governorate" id="governorate" required>
                <option value="Ariana">Ariana</li>
                <option value="Béja">Béja</option>
                <option value="Ben Arous">Ben Arous</option>
                <option value="Bizerte">Bizerte</option>
                <option value="Gabès">Gabès</option>
                <option value="Gafsa">Gafsa</option>
                <option value="Jendouba">Jendouba</option>
                <option value="Kairouan">Kairouan</option>
                <option value="Kasserine">Kasserine</option>
                <option value="Kébili">Kébili</option>
                <option value="Kef">Kef</option>
                <option value="Mahdia">Mahdia</option>
                <option value="Manouba">Manouba</option>
                <option value="Médenine">Médenine</option>
                <option value="Monasti">Monastir</option>
                <option value="Nabeul">Nabeul</option>
                <option value="Sfax">Sfax</option>
                <option value="Sidi Bouzid">Sidi Bouzid</option>
                <option value="Siliana">Siliana</option>
                <option value="Sousse">Sousse</option>
                <option value="Tataouine">Tataouine</option>
                <option value="Tozeur">Tozeur</option>
                <option value="Tunis">Tunis</option>
                <option value="Zaghouan">Zaghouan</option>
            </select>
        </div>
        <div class="form__field form__field--floatinglabel">
        <label for="city">Ville</label>
          <input type="text" name="city" id="city" placeholder="Ville" required="">
        </div>
        <div class="form__field form__field--floatinglabel">
            <label class="" for="skinTypes">Types de peaux</label>
            <select name="skinTypes" id="skintypes" required>
              <option value="Normale">Normale</option>
              <option value="Grasse">Grasse</option>
              <option value="Mixte">Mixte</option>
              <option value="Sèche">Sèche</option>
              <option value="Très Sèche">Très Sèche</option>
            </select>
        </div>
        <div class="form__field-link">
        </div>
        <div class="form__actions">
          <button type="submit" class="btn btn--secondary btn--block">Valider</button>
        </div>
        <div class="form__links">
          <a href="{{ url('/') }}/user/login" title="I already have an account">J'ai déjà un compte</a>
        </div>
      </form>
    </div>
  </div>
</div>
@endsection