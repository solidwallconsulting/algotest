@extends('site.index')
@section('content')

<div class="jumbotron">
  <div class="container">
    <h1 class="jumbotron__title"><ins>Showroom</ins> Algovita
    </h1>
  </div>
</div>
<div class="container container--mini">
  <div class="zeesl-googlemap">
    <iframe
      src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d3192.9376959438196!2d10.16389271522866!3d36.84396817293458!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x12fd33d83bb0591b%3A0xa10db97c29393e48!2salgoVita%20store%20Menzah%206!5e0!3m2!1sfr!2stn!4v1667283054870!5m2!1sfr!2stn"
      width="840" height="450" style="border:0;" allowfullscreen="" loading="lazy"
      referrerpolicy="no-referrer-when-downgrade"></iframe>
  </div>
  <div class="container">

    <div id="shopify-section-contact-blocks" class="shopify-section">
      <div class="contact__blocks contact__blocks--2">

        <div class="contact__block">
          <h2 class="contact__block-title">Notre Adresse</h2>

          <div class="contact__block-text">
            <p><strong>{{$showroom[0]->name}}</strong>
              <br>Adresse: {{$showroom[0]->adress}}
              <br>Gouvernorat :{{$showroom[0]->gov}}<br>
              Ville: {{$showroom[0]->ville}}
              <br>
            </p>
            <p></p>
          </div>

        </div>

        <div class="contact__block">
          <h2 class="contact__block-title">Nos contacts</h2>

          <div class="contact__block-text">
            <p>Tel : {{$showroom[0]->tel}}</p>
          </div>

        </div>

      </div>



    </div>


  </div>
  <div class="zeesl-googlemap">
    <iframe src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d3193.420552277528!2d10.19908751522826!3d36.83240287358599!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x12fd34e8df1978e1%3A0x5d43775e3c849d24!2sAlgoVita!5e0!3m2!1sfr!2stn!4v1670955445979!5m2!1sfr!2stn" width="840" height="450" style="border:0;" allowfullscreen="" loading="lazy" referrerpolicy="no-referrer-when-downgrade">
    </iframe>
  </div>
  <div class="container">

    <div id="shopify-section-contact-blocks" class="shopify-section">
      <div class="contact__blocks contact__blocks--2">

        <div class="contact__block">
          <h2 class="contact__block-title">Notre Adresse</h2>

          <div class="contact__block-text">
            <p><strong>{{$showroom[1]->name}}</strong>
              <br>Adresse: {{$showroom[1]->adress}}
              <br>Gouvernorat :{{$showroom[1]->gov}}<br>
              Ville: {{$showroom[1]->ville}}
              <br>
            </p>
            <p></p>
          </div>

        </div>

        <div class="contact__block">
          <h2 class="contact__block-title">Nos contacts</h2>

          <div class="contact__block-text">
            <p>Tel : {{$showroom[1]->tel}}</p>
          </div>

        </div>

      </div>



    </div>


  </div>
</div>

@endsection