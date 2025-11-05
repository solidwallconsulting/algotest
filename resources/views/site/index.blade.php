<!DOCTYPE html>
<html class="no-js supports-no-cookies" lang="fr">
<!--<![endif]-->
<meta http-equiv="content-type" content="text/html;charset=utf-8" />

<head>
<meta charset="utf-8" />
  <meta http-equiv="X-UA-Compatible" content="IE=edge" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0, user-scalable=no" />
  <link rel="shortcut icon" href="{{asset('logo.png')}}" type="image/png">
  <title>@yield('meta_title','Algovita - E-Shop Officiel &ndash; Algovita.tn')</title>
  <meta name="description" content="@yield('meta_description','Algovita Est Un Laboratoire Dermo-Cosmétique, Unique En Son Genre, Un Des Rares À Combiner L’extraction Des Principes Actifs D’algues Et La Formulation De Soins Raffinés 100% Naturels.')" />
  <meta name="robots" content="@yield('meta_roboto','index, follow')">
  <link rel="canonical" href="{{ url(Request::url()) }}" />
  <meta property="og:site_name" content="Algovita.tn">
  <meta property="og:url" content="{!! request()->fullUrl() !!}">
  <meta property="og:title" content="@yield('meta_title','Algovita - E-Shop Officiel &ndash; Algovita.tn')">
  <meta property="og:type" content="website">
  <meta property="og:description" content="@yield('meta_description','Algovita Est Un Laboratoire Dermo-Cosmétique, Unique En Son Genre, Un Des Rares À Combiner L’extraction Des Principes Actifs D’algues Et La Formulation De Soins Raffinés 100% Naturels.')">
  <meta property="og:image" content="@yield('org_image','https://algovita.tn/algovita.png')" />
  <meta property="og:image:width" content="512" />
  <meta property="og:image:height" content="512" />
  <meta property="twitter:card" content="summary">
  <meta property="twitter:title" content="@yield('meta_title','Algovita - E-Shop Officiel &ndash; Algovita.tn')">
  <meta property="twitter:description" content="@yield('meta_description','Algovita Est Un Laboratoire Dermo-Cosmétique, Unique En Son Genre, Un Des Rares À Combiner L’extraction Des Principes Actifs D’algues Et La Formulation De Soins Raffinés 100% Naturels.')">
  <meta property="twitter:image" content="@yield('org_image','https://algovita.tn/algovita.png')" />
  <meta property="twitter:image:width" content="512" />
  <meta property="twitter:image:height" content="512" />
  <meta name="csrf-token" content="{{ csrf_token() }}">
  <link rel="alternate" hreflang="fr" href="{{ url('/')}}" />
  <link rel="alternate" hreflang="x-default" href="{{ url('/')}}" />
  <link type="text/css"
    href="{{ url('/')}}/cdn.shopify.com/s/files/1/0068/0932/1537/t/4/assets/vendors%40layout.theme.min70a3.css?v=91882615722423106741611753985"
    rel="stylesheet">
  <link type="text/css"
    href="{{ url('/')}}/cdn.shopify.com/s/files/1/0068/0932/1537/t/4/assets/layout.theme.min090a.css?v=15505637431101579521653923985"
    rel="stylesheet">
  <link rel="stylesheet"
    href="https://owlcarousel2.github.io/OwlCarousel2/assets/owlcarousel/assets/owl.carousel.min.css">
  <link rel="stylesheet"
    href="https://owlcarousel2.github.io/OwlCarousel2/assets/owlcarousel/assets/owl.theme.default.min.css">
  <!-- Meta Pixel Code -->
<script>
!function(f,b,e,v,n,t,s)
{if(f.fbq)return;n=f.fbq=function(){n.callMethod?
n.callMethod.apply(n,arguments):n.queue.push(arguments)};
if(!f._fbq)f._fbq=n;n.push=n;n.loaded=!0;n.version='2.0';
n.queue=[];t=b.createElement(e);t.async=!0;
t.src=v;s=b.getElementsByTagName(e)[0];
s.parentNode.insertBefore(t,s)}(window, document,'script',
'https://connect.facebook.net/en_US/fbevents.js');
fbq('init', '969417284618801');
fbq('track', 'PageView');
</script>
<noscript><img height="1" width="1" style="display:none"
src="https://www.facebook.com/tr?id=969417284618801&ev=PageView&noscript=1"
/></noscript>
<!-- End Meta Pixel Code -->
  <script>
    document.documentElement.className = document.documentElement.className.replace('no-js', 'js');
    window.theme = {
      strings: {
        addToCart: "Ajouter au panier",
        soldOut: "Épuisé",
        emailAlert: "M\u0026#39;avertir par e-mail",
        unavailable: "Indisponible",
        article: "article",
        articles: "articles",
        product: "produit",
        products: "produits",
        sample: "échantillon",
        samples: "échantillons",
        samplesLabel: "[En cadeau] 1 échantillons offerts",
        samplesSelect: "Sélectionner",
        samplesEdit: "Modifier",
        freeSingular: "offert",
        freePlural: "offerts",
        cookieMessage: "Nous utilisons des cookies pour vous assurer la meilleure expérience sur notre site. En continuant la navigation, vous acceptez nos conditions.",
        cookieDismiss: "J\u0026#39;accepte",
        cookieLinkLabel: "En savoir plus",
        cookieLinkUrl: "\/pages\/politique-des-cookies",
        deliveryEditPickup: "Changer",
        bundleLabel: "Composition du kit"
      },
      cartDetails: { "note": null, "attributes": {}, "original_total_price": 0, "total_price": 0, "total_discount": 0, "total_weight": 0.0, "item_count": 0, "items": [], "requires_shipping": false, "currency": "EUR", "items_subtotal_price": 0, "cart_level_discount_applications": [] },
      shopPrefix: "algovita",
      giftCardProduct: 3959205199937,
      cartCount: 0,
      moneyFormat: "\u003cspan class=mw-price\u003e10€\u003c\/span\u003e",
      moneyWithCurrencyFormat: "\u003cspan class=mw-price\u003e10€\u003c\/span\u003e",
      shopCurrency: "EUR",
      templateName: "index",
      rootUrl: "",
      samples: [],
      gifts: []
    };
  </script>
  <script type="text/javascript"
    src="{{ url('/')}}/cdn.shopify.com/s/files/1/0068/0932/1537/t/4/assets/vendors%40layout.checkout.min%40layout.theme.minfebb.js?v=116718794266140495431649049428"
    defer="defer"></script>
  <link rel="prefetch"
    href="{{ url('/')}}/cdn.shopify.com/s/files/1/0068/0932/1537/t/4/assets/layout.checkout.min3152.js?v=11138647865596240161653923981"
    as="script">
  <script type="text/javascript"
    src="{{ url('/')}}/cdn.shopify.com/s/files/1/0068/0932/1537/t/4/assets/vendors%40layout.theme.mine3ae.js?v=134581472252602678691649049429"
    defer="defer"></script>
  <script type="text/javascript"
    src="{{ url('/')}}/cdn.shopify.com/s/files/1/0068/0932/1537/t/4/assets/layout.theme.min83c4.js?v=35352441372982937331653923982"
    defer="defer"></script>
  <script>
    $('.needsclick').css('display', 'none');​​​​​​
  </script>
  <script src="https://api.tiles.mapbox.com/mapbox-gl-js/v2.9.2/mapbox-gl.js"></script>
  <link href="https://api.tiles.mapbox.com/mapbox-gl-js/v2.9.2/mapbox-gl.css" rel="stylesheet" />
  <script>window.performance && window.performance.mark && window.performance.mark('shopify.content_for_header.start');</script>
  <script type="module">!function (o) { (o.Shopify = o.Shopify || {}).modules = !0 }(window);</script>
  <script>!function (o) { function n() { var o = []; function n() { o.push(Array.prototype.slice.apply(arguments)) } return n.q = o, n } var t = o.Shopify = o.Shopify || {}; t.loadFeatures = n(), t.autoloadFeatures = n() }(window);</script>
  <script>(function () {
      function asyncLoad() {
        var urls = ["{{ url('/')}}\/cdn.weglot.com\/weglot_script_tag.js"];
        for (var i = 0; i < urls.length; i++) {
          var s = document.createElement('script');
          s.type = 'text/javascript';
          s.async = true;
          s.src = urls[i];
          var x = document.getElementsByTagName('script')[0];
          x.parentNode.insertBefore(s, x);
        }
      };
      if (window.attachEvent) {
        window.attachEvent('onload', asyncLoad);
      } else {
        window.addEventListener('load', asyncLoad, false);
      }
    })();
  </script>
   <!-- Google tag (gtag.js) -->
   <script async src="https://www.googletagmanager.com/gtag/js?id=G-T20WQJYHPW"></script>
   <script>
   window.dataLayer = window.dataLayer || [];
   function gtag(){dataLayer.push(arguments);}
   gtag('js', new Date());
   gtag('config', 'G-T20WQJYHPW');
  </script>
  <!-- Google tag (gtag.js) -->

  <style id="shopify-dynamic-checkout-cart">
    @media screen and (min-width: 750px) {
      #dynamic-checkout-cart {
        min-height: 50px;
      }
    }

    @media screen and (max-width: 750px) {
      #dynamic-checkout-cart {
        min-height: 120px;
      }
    }
  </style>
  <style>
    #map {
      height: 100%;
      width: 100%;
      padding: 0px;
      border-width: 0px;
      margin: 0px;
      left: 0px;
      top: 0px;
    }

    .marker {
      background-image: url('/mapbox-icon.png');
      background-size: cover;
      width: 50px;
      height: 50px;
      border-radius: 50%;
      cursor: pointer;
    }

    .mapboxgl-popup {
      max-width: 200px;
    }

    .mapboxgl-popup-content {
      text-align: center;
      font-family: 'Open Sans', sans-serif;
    }
  </style>
  <style>
    /* CARDS */
    .cards {
      display: grid;
      grid-template-columns: repeat(4, 1fr);
      grid-auto-rows: auto;
      grid-gap: 1rem;
    }

    .card {
      padding: 20px;
      width: 100%;
      min-height: 200px;
      grid-template-rows: 20px 50px 1fr 50px;
      border-radius: 10px;
      box-shadow: 0px 6px 10px rgba(0, 0, 0, 0.25);
      transition: all 0.2s;
    }

    .card:hover {
      box-shadow: 0px 6px 10px rgba(0, 0, 0, 0.4);
      transform: scale(1.01);
    }

    .card__link,
    .card__exit,
    .card__icon {
      position: relative;
      text-decoration: none;
      color: #80b9ca;
    }

    .card__link::after {
      position: absolute;
      top: 25px;
      left: 0;
      content: "";
      width: 0%;
      height: 3px;
      background-color: rgba(255, 255, 255, 0.6);
      transition: all 0.5s;
    }

    .card__link:hover::after {
      width: 100%;
      color: #80b9ca;
    }

    .card__exit {
      grid-row: 1/2;
      justify-self: end;
    }

    .card__icon {
      grid-row: 2/3;
      font-size: 20px;
      color: #80b9ca;
    }

    .card__title {
      grid-row: 3/4;
      font-weight: 400;
      /*color: #ffffff;*/
    }

    .card__apply {
      grid-row: 4/5;
      align-self: center;
    }

    /* CARD BACKGROUNDS */

    .card-1 {
      background: #ffffff;
      border: 2px solid #041f42;
    }

    .card-2 {
      background: radial-gradient(#fbc1cc, #fa99b2);
    }

    .card-3 {
      background: radial-gradient(#76b2fe, #b69efe);
    }

    .card-4 {
      background: radial-gradient(#60efbc, #58d5c9);
    }

    .card-5 {
      background: radial-gradient(#f588d8, #c0a3e5);
    }

    /* RESPONSIVE */
    @media (max-width: 1600px) {
      #paraCard {
        margin-top: 2rem;
      }
    }

    @media (max-width: 1000px) {
      #paraCard {
        margin-top: 2rem;
      }

      .cards {
        justify-content: center;
        display: grid;
        grid-template-columns: repeat(2, 1fr);
        grid-auto-rows: auto;
        grid-gap: 1rem;
      }
    }

    @media (max-width: 900px) {
      .cards {
        justify-content: center;
        display: grid;
        grid-template-columns: repeat(1, 1fr);
        grid-auto-rows: auto;
        grid-gap: 1rem;
      }
    }
  </style>

  <style>
    .fade.in {
      opacity: 1;
    }

    .alert-error {
      color: #a94442;
      background-color: #f2dede;
      border-color: #ebccd1;
    }

    .alert-success {
      color: #3c763d;
      background-color: #dff0d8;
      border-color: #d6e9c6;
    }

    .alert-dismissable,
    .alert-dismissible {
      padding-right: 35px;
    }

    .alert {
      padding: 15px;
      margin-bottom: 20px;
      border: 1px solid transparent;
      border-radius: 4px;
    }

    .alert-dismissable .close,
    .alert-dismissible .close {
      position: relative;
      top: -2px;
      right: -21px;
      color: inherit;
    }

    a.close {
      text-decoration: none !important;
      font-size: 18px !important;
      line-height: 1.2;
    }

    .close {
      float: right;
      font-size: 21px;
      font-weight: 700;
      line-height: 1;
      color: #000;
      text-shadow: 0 1px 0 #fff;
      filter: alpha(opacity=20);
      opacity: .2;
    }
  </style>
  <script>window.performance && window.performance.mark && window.performance.mark('shopify.content_for_header.end');</script>
  <script>
    let shop_domain = "algovita.tn";
    let shop_domain_split = shop_domain.split('.');
    let shop_locale = shop_domain_split[0];
    let lang;
    let navCategory1 = null;
    let navCategory2 = null;
    let navCategory3 = null;
    let navCategory4 = '';

    dataLayer = [{
      'user_id': null,
      'user_status': "Non connected",
      'client_type': null,
      'nav_environment': "Production",
      'nav_brand': "Algovita",
      'nav_country_version': shop_locale,
      'nav_language_version': "fr",
      'nav_page_template': "Homepage",
      'nav_category_1': navCategory1,
      'nav_category_2': navCategory2,
      'nav_category_3': navCategory3,
      'nav_category_4': navCategory4
    }];

    setTimeout(function () {
      lang = $('.wgcurrent').attr('data-l');

      window.dataLayer[0] = {
        'user_id': null,
        'user_status': "Non connected",
        'client_type': null,
        'nav_environment': "Production",
        'nav_brand': "Algovita",
        'nav_country_version': shop_locale,
        'nav_language_version': lang,
        'nav_page_template': "Homepage"
      };

      $('.wg-li > a').on('click', function () {
        lang = $('.wgcurrent').attr('data-l');
        window.dataLayer[0] = {
          'user_id': null,
          'user_status': "Non connected",
          'client_type': null,
          'nav_environment': "Production",
          'nav_brand': "Algovita",
          'nav_country_version': shop_locale,
          'nav_language_version': lang,
          'nav_page_template': "Homepage"
        };
      });

      $('.header__megaroll-col-links a').on('click', function () {
        let navPath = $(this).attr('data-path');
        let navPathSplit = navPath.split('|');
        navCategory1 = navPathSplit[0];
        navCategory2 = navPathSplit[1];
        navCategory3 = navPathSplit[2];

        window.dataLayer[0] = {
          'user_id': null,
          'user_status': "Non connected",
          'client_type': null,
          'nav_environment': "Production",
          'nav_brand': "Algovita",
          'nav_country_version': shop_locale,
          'nav_language_version': lang,
          'nav_page_template': "Homepage",
          'nav_category_1': navCategory1,
          'nav_category_2': navCategory2,
          'nav_category_3': navCategory3
        };
      });

      $('.template-collection [data-tab-handle]').on('click', function () {
        navCategory4 = $(this).find('.tabs__nav-item-title').html();

        window.dataLayer[0] = {
          'user_id': null,
          'user_status': "Non connected",
          'client_type': null,
          'nav_environment': "Production",
          'nav_brand': "Algovita",
          'nav_country_version': shop_locale,
          'nav_language_version': lang,
          'nav_page_template': "Homepage",
          'nav_category_1': null,
          'nav_category_2': null,
          'nav_category_3': null,
          'nav_category_4': navCategory4
        };
      });
    }, 1000);
  </script>
  <script>window.dataLayer = window.dataLayer || [];</script>
  <script>window.crossSellTracking = {}
    window.viewCartTracking = {
      items: []
    }
  </script>
  <!--Start Weglot Script-->
  <script src="{{ url('/')}}/cdn.weglot.com/weglot.min.js"></script>
  <script id="has-script-tags">Weglot.initialize({ api_key: "wg_e46ad0b8df89ce3524e64d7000768d1b1" });</script>
  <!--End Weglot Script-->

  <link rel="alternate" hreflang="fr" href="{{ url('/')}}">
  <link rel="alternate" hreflang="en" href="{{ url('/')}}">


  <!-- BEGIN app block: shopify://apps/klaviyo-email-marketing-sms/blocks/klaviyo-onsite-embed/2632fe16-c075-4321-a88b-50b567f42507 -->

  <!-- END app app block -->
  <link href="https://monorail-edge.shopifysvc.com/" rel="dns-prefetch">
  <script>(function () { if ("sendBeacon" in navigator && "performance" in window) { var session_token = document.cookie.match(/_shopify_s=([^;]*)/); function handle_abandonment_event(e) { var entries = performance.getEntries().filter(function (entry) { return /monorail-edge.shopifysvc.com/.test(entry.name); }); if (!window.abandonment_tracked && entries.length === 0) { window.abandonment_tracked = true; var currentMs = Date.now(); var navigation_start = performance.timing.navigationStart; var payload = { shop_id: 6809321537, url: window.location.href, navigation_start, duration: currentMs - navigation_start, session_token: session_token && session_token.length === 2 ? session_token[1] : "", page_type: "index" }; window.navigator.sendBeacon("https://monorail-edge.shopifysvc.com/v1/produce", JSON.stringify({ schema_id: "online_store_buyer_site_abandonment/1.1", payload: payload, metadata: { event_created_at_ms: currentMs, event_sent_at_ms: currentMs } })); } } window.addEventListener('pagehide', handle_abandonment_event); } }());</script>
</head>

<body class="template-page">

  <div id="shopify-section-topbar" class="shopify-section shopify-section--topbar">
    <section class="topbar" data-section-id="topbar" data-section-type="topbar">

      <div class="topbar__languages"></div>

      <div class="topbar__promo" style="--marquee-duration: 11s;">
        @foreach($pubs as $pub)
        <ul>
          <li class="active"><a href="{{$pub->link}}" title="{{$pub->content}}">{{$pub->content}}</a></li>
        </ul>
        @endforeach
      </div>

      <div class="topbar__currencies">

        <div style="padding-top: 0.60rem;">
          <a class="header__actions-item" href="{{ url('/')}}/rendezvous" title="Rendez vous">
            <span><svg fill="#041f42" width="25px" height="25px" viewBox="0 0 1024 1024" xmlns="http://www.w3.org/2000/svg"><g id="SVGRepo_bgCarrier" stroke-width="0"></g><g id="SVGRepo_tracerCarrier" stroke-linecap="round" stroke-linejoin="round"></g><g id="SVGRepo_iconCarrier"><path d="M266.815 537.708c0 22.62-18.34 40.96-40.96 40.96s-40.96-18.34-40.96-40.96 18.34-40.96 40.96-40.96 40.96 18.34 40.96 40.96zm182.77 0c0 22.62-18.34 40.96-40.96 40.96s-40.96-18.34-40.96-40.96 18.34-40.96 40.96-40.96 40.96 18.34 40.96 40.96zm182.775 0c0 22.62-18.34 40.96-40.96 40.96s-40.96-18.34-40.96-40.96 18.34-40.96 40.96-40.96 40.96 18.34 40.96 40.96zm182.77 0c0 22.62-18.34 40.96-40.96 40.96s-40.96-18.34-40.96-40.96 18.34-40.96 40.96-40.96 40.96 18.34 40.96 40.96zM266.815 679.347c0 22.62-18.34 40.96-40.96 40.96s-40.96-18.34-40.96-40.96 18.34-40.96 40.96-40.96 40.96 18.34 40.96 40.96zm182.77 0c0 22.62-18.34 40.96-40.96 40.96s-40.96-18.34-40.96-40.96 18.34-40.96 40.96-40.96 40.96 18.34 40.96 40.96zm182.775 0c0 22.62-18.34 40.96-40.96 40.96s-40.96-18.34-40.96-40.96 18.34-40.96 40.96-40.96 40.96 18.34 40.96 40.96zm182.77 0c0 22.62-18.34 40.96-40.96 40.96s-40.96-18.34-40.96-40.96 18.34-40.96 40.96-40.96 40.96 18.34 40.96 40.96zM266.815 820.988c0 22.62-18.34 40.96-40.96 40.96s-40.96-18.34-40.96-40.96 18.34-40.96 40.96-40.96 40.96 18.34 40.96 40.96zm182.77 0c0 22.62-18.34 40.96-40.96 40.96s-40.96-18.34-40.96-40.96 18.34-40.96 40.96-40.96 40.96 18.34 40.96 40.96zm182.775 0c0 22.62-18.34 40.96-40.96 40.96s-40.96-18.34-40.96-40.96 18.34-40.96 40.96-40.96 40.96 18.34 40.96 40.96zm182.77 0c0 22.62-18.34 40.96-40.96 40.96s-40.96-18.34-40.96-40.96 18.34-40.96 40.96-40.96 40.96 18.34 40.96 40.96zM228.18 81.918v153.6c0 11.311 9.169 20.48 20.48 20.48s20.48-9.169 20.48-20.48v-153.6c0-11.311-9.169-20.48-20.48-20.48s-20.48 9.169-20.48 20.48zm528.09 0v153.6c0 11.311 9.169 20.48 20.48 20.48s20.48-9.169 20.48-20.48v-153.6c0-11.311-9.169-20.48-20.48-20.48s-20.48 9.169-20.48 20.48z"></path><path d="M890.877 137.517c33.931 0 61.44 27.509 61.44 61.44v703.375c0 33.931-27.509 61.44-61.44 61.44h-757.76c-33.931 0-61.44-27.509-61.44-61.44V198.957c0-33.931 27.509-61.44 61.44-61.44h757.76zm-757.76 40.96c-11.309 0-20.48 9.171-20.48 20.48v703.375c0 11.309 9.171 20.48 20.48 20.48h757.76c11.309 0 20.48-9.171 20.48-20.48V198.957c0-11.309-9.171-20.48-20.48-20.48h-757.76z"></path><path d="M575.03 338.288c0-33.93-27.51-61.44-61.44-61.44s-61.44 27.51-61.44 61.44c0 33.93 27.51 61.44 61.44 61.44s61.44-27.51 61.44-61.44zm40.96 0c0 56.551-45.849 102.4-102.4 102.4s-102.4-45.849-102.4-102.4c0-56.551 45.849-102.4 102.4-102.4s102.4 45.849 102.4 102.4z"></path></g></svg></span>
          </a>
          <a class="header__actions-item" href="{{ url('/')}}/partners" title="Nos partenaires">
            <span><svg fill="#041f42" height="25px" width="25px" version="1.1" id="Layer_1" xmlns="http://www.w3.org/2000/svg" xmlns:xlink="http://www.w3.org/1999/xlink" viewBox="0 0 511.996 511.996" xml:space="preserve" stroke="#041f42"><g id="SVGRepo_bgCarrier" stroke-width="0"></g><g id="SVGRepo_tracerCarrier" stroke-linecap="round" stroke-linejoin="round"></g><g id="SVGRepo_iconCarrier"> <g> <g> <g> <path d="M213.347,341.329c0,6.4,5.653,11.52,12.267,10.56c5.333-0.747,9.067-5.547,9.067-10.88v-64.64 c75.52-8.853,138.56-79.36,138.667-158.933c0-5.973-4.693-10.773-10.667-10.773h-288c-5.867,0-10.667,4.8-10.667,10.667 c0,83.413,69.227,156.48,149.333,159.68V341.329z M85.773,127.996h265.813c-5.653,69.333-65.28,128-132.907,128 S91.427,197.329,85.773,127.996z"></path> <path d="M266.36,490.662h-31.68v-53.013c0-5.333-3.84-10.133-9.067-10.88c-6.613-0.96-12.267,4.16-12.267,10.56v53.333h-31.68 c-5.333,0-10.133,3.84-10.88,9.067c-0.96,6.613,4.16,12.267,10.56,12.267h85.333c6.4,0,11.52-5.653,10.56-12.267 C276.493,494.502,271.693,490.662,266.36,490.662z"></path> <path d="M422.413,61.329C374.093,5.436,269.027-0.964,210.787,0.102c-14.507,0.32-34.027,2.987-44.16,14.293 c-4.8,5.227-7.147,12.267-6.507,19.307c0.533,9.493,5.013,18.347,12.267,24.427c12.8,10.88,35.2,14.827,68.16,11.947 c45.547-3.947,81.28-29.653,90.027-36.587c30.08,8,57.813,21.013,75.733,41.707c17.92,20.693,23.893,46.507,18.56,79.04 c-20.053,120.853-143.787,133.333-149.013,133.76c-5.867,0.213-10.453,5.227-10.24,11.093c0.213,5.867,5.227,10.453,11.093,10.24 c0.32,0,0.64,0,0.96,0c1.493-0.107,145.387-14.187,168.107-151.467C452.28,119.142,444.387,86.716,422.413,61.329z M238.733,48.742c-33.28,2.88-46.933-2.24-52.587-6.933c-2.88-2.453-4.693-5.973-4.8-9.813c-0.213-1.173,0.213-2.453,1.067-3.307 c3.733-4.053,15.253-7.04,28.8-7.253c3.733-0.107,7.573-0.107,11.627-0.107c22.827,0,50.88,1.28,78.933,5.973 C287.16,35.942,264.547,46.609,238.733,48.742z"></path> <path d="M244.92,378.769c-68.053-4.16-81.387-20.907-83.947-27.947c-5.44-14.613,13.653-33.707,13.867-33.92 c4.267-4.053,4.373-10.88,0.32-15.04c-4.053-4.267-10.88-4.373-15.04-0.32c-1.173,1.173-29.44,28.693-19.2,56.64 c8.96,24.533,42.56,38.187,102.72,41.92c58.347,3.52,72.213,18.24,75.413,26.773c5.76,15.68-13.12,38.613-20.16,45.44 c-4.16,4.16-4.16,10.987,0.107,15.04c4.053,4.053,10.56,4.16,14.72,0.32c3.84-3.627,36.907-36.693,25.387-68.16 C330.147,395.409,299.32,382.182,244.92,378.769z"></path> </g> </g> </g> </g></svg></span>
          </a>
          <a class="header__actions-item" href="{{ url('/')}}/shops" title="Nos boutiques">
            <span class="icon-pin"></span></a>
          <a class="header__actions-item" href="{{url('/')}}/user/profile" title="Mon compte">
            <span class="icon-user"></span>
          </a>
          <a class="header__actions-item" data-shutter-open="cart" href="#" title="Panier" onclick='return openCart()'>
            <span class="icon-cart"></span>
            <span id="card-total" class="header__actions-count" data-cart-count>@if(Session::has('count'))
              {{Session::get('count')}}
              @else
              {{ Cart::getTotalQuantity()}}
              @endif
            </span>
          </a>
        </div>
      </div>
    </section>
  </div>
  <div id="shopify-section-header" class="shopify-section shopify-section--header">
    <header class="header" data-section-id="header" data-section-type="header" role="banner">

      <div class="header__banner">

        <nav class="header__menu" style="text-transform: capitalize;">
          <ul>

            <li class="header__menu-item"><a href="#" title="Nos produits" data-menu-item="nos-produits">Nos
                produits</a></li>

            <li class="header__menu-item"><a href="{{url('/')}}/packs-coffrets" title="Nos packs" data-menu-item="Nos-packs">Nos packs</a></li>
            
            <li class="header__menu-item"><a href="#" title="Nos gammes" data-menu-item="nos-gammes">Nos
                gammes</a></li>

            <li class="header__menu-item"><a href="#" title="Diagnostic de peau" data-menu-item="types-de-peau">Diagnostic de
                peau</a></li>

            <li class="header__menu-item"><a href="#" title="La marque" data-menu-item="la-marque">La marque</a></li>

          </ul>
        </nav>


        <span class="header__offcanvas">
          <span class="icon-menu"></span>
        </span>


        <a class="header__logo" href="{{ url('/')}}" title="Algovita">
          <div class="header__logo-dark"><img
              src="{{ url('/')}}/s3.png"
              data-src="{{ url('/')}}/s3.png"
              data-widths="[300, 600]" data-ratio="container"  class="lazyload" alt="Algovita" style="width: 100%;"/>
          </div>

          <div class="header__logo-light"><img
              src="{{ url('/')}}/lightlogo.png"
              data-src="{{ url('/')}}/lightlogo.png"
              data-widths="[300, 600]" data-ratio="container"  class="lazyload" alt="Algovita" style="width: 100%;"/>
          </div>

        </a>


        <div class="header__actions">
          <a class="header__actions-item hide" data-shutter-open="cart" href="/cart" title="Panier" id="panier" onclick='return openCart()'>
            <span class="icon-cart"></span>
            <span id="total-card" class="header__actions-count" data-cart-count>@if(Session::has('count'))
              {{Session::get('count')}}
              @else
              {{ Cart::getTotalQuantity()}}
              @endif
           </span>
          </a>
          
          <div class="topbar__marketswitcher" style="left:13rem;">
            <a class="topbar__marketswitcher-label" onclick="location.replace('/page/club-privilèges'),'_top'">Devenir Privilèges</a>
            <a class="topbar__marketswitcher-label" style="margin: 12px;" onclick="location.replace('/protocole-célèbre'),'_top'">Protocoles Célèbres</a>
          </div>
        </div>

      </div>


      <div class="header__megarolls" style="text-transform: capitalize;">

        <div class="header__megaroll" data-megaroll-name="nos-gammes">
          <div class="container">
            @foreach($categories as $categorie)
            <div class="header__megaroll-col">
              <ul class="header__megaroll-col-links">
                <li>
                  <a href="/gammes/{{$categorie->model}}" title="{{$categorie->name}}" data-path=""
                    data-visual-src="{{url('/')}}/{{$categorie->image}}"
                    data-visual-quote="{{$categorie->name}}"><b style="font-size: 18px;">{{$categorie->name}}</b></a>
                </li>
                @foreach($categorie->gammes as $gamme)
                  @if(($gamme->products->count() > 0 && $gamme->hidden != 1) || ($gamme->packs->count() > 0 && $gamme->hidden != 1))
                    <li>
                     <a href="/gammes/{{$categorie->model}}/{{$gamme->model}}" title="{{$gamme->name}}" data-path=""
                       data-visual-src="{{url('/')}}/{{$gamme->image}}"
                       data-visual-quote="{{$gamme->name}}">{{$gamme->name}}</a>
                    </li>
                  @endif
                @endforeach
              </ul>

            </div>
            @endforeach
            <div class="header__megaroll-visual lazyload"
              data-bg="bio.jpeg" style="left: 6rem;">
              <div class="header__megaroll-visual-image"></div>
              <div class="header__megaroll-visual-quote"></div>
            </div>
          </div>
        </div>

        <div class="header__megaroll" data-megaroll-name="types-de-peau">
          <div class="container">
            <div class="header__megaroll-col">
              <ul class="header__megaroll-col-links">
              @foreach($skintypes as $skintype )
                <li>
                  <a href="{{url('/')}}/skintypes/{{$skintype->model}}" title="{{$skintype->name}}"
                    data-path="Types de peau||{{$skintype->name}}"
                    data-visual-src="{{url('/')}}/{{$skintype->image}}"
                    data-visual-quote="{{$skintype->description}}">{{$skintype->name}}</a>
                </li>
              @endforeach
                <li style="margin-top:10px;">
                  <a style="border:solid 1px #041f42; padding: 9px;" href="{{url('/')}}/rendezvous" title="Rendez vous de diagnostic de peau"
                    data-path="Rendez vous de diagnostic de peau" data-visual-src="{{url('/')}}/machine.jpeg"
                    data-visual-quote="Profitez d'un diagnostic de peau par notre skin analyser">Rendez vous de
                    diagnostic
                  </a>
                </li>
              </ul>
             
            </div>
            <div class="header__megaroll-visual lazyload"
              data-bg="{{url('/')}}/machine.jpeg" style="left: 6rem;">
              <div class="header__megaroll-visual-image"></div>
              <div class="header__megaroll-visual-quote"></div>
            </div>
          </div>
        </div>

        <div class="header__megaroll" data-megaroll-name="la-marque">
          <div class="container">

            <div class="header__megaroll-col">

              <div class="header__megaroll-col-title">La marque</div>

              <ul class="header__megaroll-col-links">
                <li>
                  <a href="{{url('/')}}/our-history" title="Notre Histoire"
                    data-path="La marque|La marque|Notre Histoire">Notre Histoire</a>
                </li>
              </ul>

            </div>

            <div class="header__megaroll-col">

              <div class="header__megaroll-col-title">Conseils d'experts</div>

              <ul class="header__megaroll-col-links">
                @foreach($blogs as $blog)
                <li>
                  <a href="{{url('/')}}/conseils-experts/{{$blog->titre}}" title="{{$blog->titre}}"
                    data-path="La marque|Conseils d'experts|{{$blog->titre}}">{{$blog->titre}}</a>
                </li>
                @endforeach
               

              </ul>

            </div>



            <div class="header__megaroll-visual lazyload"
              data-bg="/bg_box2.jpeg" style="left: 6rem;">
              <div class="header__megaroll-visual-image"></div>
              <div class="header__megaroll-visual-quote"></div>
            </div>
          </div>
        </div>
        <div class="header__megaroll" data-megaroll-name="nos-produits">
          <div class="container">
            @foreach($soins as $soin)
            <div class="header__megaroll-col">
              <div class="header__megaroll-col-title">{{$soin->name}}</div>
              <ul class="header__megaroll-col-links">
                @foreach($soin->types as $type) 
                  @if($type->isProduct == 1)
                    <li class="offcanvas__nav-subitem">
                    <a href="{{url('/')}}/packs-coffrets" title="{{$type->name}}" data-path=""
                    data-visual-src="{{url('/')}}/{{$type->image}}"
                    data-visual-quote="{{$type->name}}" style="font-weight: 500;">{{$type->name}}</a>
                    </li>
                  @else
                     @if($type->model === "complements-alimentaires")
                      <li class="offcanvas__nav-subitem">
                        <a href="{{url('/')}}/products/{{$type->model}}" title="{{$type->name}}" data-path=""
                        data-visual-src="{{url('/')}}/{{$type->image}}"
                        data-visual-quote="{{$type->name}}" style="font-weight: 500; border-top: 2px solid #041f42;padding-top: 2px;">{{$type->name}}</a>
                      </li>
                      @elseif($type->model === "parfums")
                       <li class="offcanvas__nav-subitem">
                        <a href="{{url('/')}}/products/{{$type->model}}" title="{{$type->name}}" data-path=""
                        data-visual-src="{{url('/')}}/{{$type->image}}"
                        data-visual-quote="{{$type->name}}" style="font-weight: 500;">{{$type->name}}</a>
                      </li>
                      @else
                      <li class="offcanvas__nav-subitem">
                        <a href="{{url('/')}}/products/{{$type->model}}" title="{{$type->name}}" data-path=""
                        data-visual-src="{{url('/')}}/{{$type->image}}"
                        data-visual-quote="{{$type->name}}">{{$type->name}}</a>
                      </li>
                    @endif  
                  @endif  
                  @endforeach
              </ul>

            </div>
            @endforeach
            <div class="header__megaroll-visual lazyload"
              data-bg="{{url('/')}}/machine.jpeg" style="left: 6rem;">
              <div class="header__megaroll-visual-image"></div>
              <div class="header__megaroll-visual-quote"></div>
            </div>
          </div>
        </div>
       
      </div>

    </header>

    <div class="header__placeholder"></div>

    <div class="header__overlay"></div>
  </div>


  @yield('content')

  <!-- begin services -->
  <div id="shopify-section-reinsurance" class="shopify-section shopify-section--reinsurance" style="margin-top: 2rem;">
    <div class="reinsurance" data-section-id="reinsurance" data-section-type="reinsurance"
      style="background: rgb(4, 31, 66);">
      <div class="container">

        <div class="reinsurance__item">

          <div class="reinsurance__item-icon"><img src="{{ url('/')}}/icon/9cb9c087-eb4b-4ca5-9920-d45976e785bf.png"
              data-src="{{ url('/')}}/icon/9cb9c087-eb4b-4ca5-9920-d45976e785bf.png" data-widths="[40, 80]"
              data-ratio="container" data-sizes="auto" class="lazyload" alt="Livraison rapide &amp; offerte" /></div>

          <div class="reinsurance__item-title" style="color:#fff;text-transform: capitalize;">Livraison rapide</div>

          <div class="reinsurance__item-text" style="color:#fff">
           
          </div>

        </div>

        <div class="reinsurance__item">

          <div class="reinsurance__item-icon"><svg xmlns="http://www.w3.org/2000/svg"
              xmlns:xlink="http://www.w3.org/1999/xlink" preserveAspectRatio="xMidYMid meet" version="1.0"
              viewBox="0.0 0.0 56.0 40.0" zoomAndPan="magnify"
              style="fill: rgb(255, 255, 255);width: 80px;height: 40px;" role="img"
              aria-label="Mail Envelope Illustration">
              <g id="__id43_sa96dn8mjc">
                <path
                  d="m10 8c-3.3137 0-6 2.6822-6 6 0.07439 9.0983 2e-4 18.728 0 28 0 3.1932 2.4839 5.7776 5.625 5.9688l44.625 0.03125c3.1993-0.1292 5.75-2.7649 5.75-6v-29.031c-0.48549-2.8287-2.9413-4.9688-5.9062-4.9688-14.69 0.00667-29.398 8e-5 -44.094 0zm-0.09375 3.1562h44.375l-21.469 21.469c-0.39174 0.39174-1.0145 0.39174-1.4062 0l-21.5-21.469zm47.094 1.5312v29.094c0 1.7334-0.6245 2.7125-1.875 3.0625l-15.125-15.156 17-17zm-49.656 0.125 16.719 16.719-15.281 15.281c-1.0462-0.35303-1.4104-1.1953-1.4375-2.3438v-29.656zm18.844 18.812 5.2188 5.25c0.39174 0.39174 1.0145 0.39174 1.4062 0l5.0625-5.0625 13.188 13.188h-38.25l13.375-13.375z"
                  transform="translate(-4 -8)" style="fill: inherit;"></path>
              </g>
            </svg>
          </div>

          <div class="reinsurance__item-title" style="color:#fff;text-transform: capitalize;">Service client</div>

          <div class="reinsurance__item-text" style="color:#fff">
            {{$info->email}}<br>{{$info->phone}}
          </div>

        </div>

        <div class="reinsurance__item">

          <div class="reinsurance__item-icon"><img src="{{ url('/')}}/icon/32ad3773-5c66-47ba-b3dc-f366cc9b844f.png"
              data-src="{{ url('/')}}/icon/32ad3773-5c66-47ba-b3dc-f366cc9b844f.png" data-widths="[40, 80]"
              data-ratio="container" data-sizes="auto" class="lazyload" alt="Mode de paiement" />
          </div>

          <div class="reinsurance__item-title" style="color:#fff;text-transform: capitalize;">Mode de paiement</div>

          <div class="reinsurance__item-text" style="color:#fff">
            En ligne ou à la livraison
          </div>

        </div>



      </div>
    </div>



  </div>
  <!-- end services -->
  <!-- footer -->
  <div id="shopify-section-footer" class="shopify-section shopify-section--footer">
    <footer class="footer" data-section-id="footer" data-section-type="footer">

      <div class="container" style="text-transform: capitalize;">
        <div class="footer__columns">

          <div class="footer__column footer__column--text">


            <h1 class="footer__column-text">
              {{$info->description}}
            </h1>


            <div class="footer__socials">

              <a href="{{$info->instagram}}" title="Instagram" target="_blank">
                <span class="icon-instagram"></span>
              </a>
              <a href="{{$info->facebook}}" title="Facebook" target="_blank">
                <span class="icon-facebook"></span>
              </a>


            </div>


            <div class="footer__marketswitcher">
              <a class="footer__marketswitcher-label"></a>
            </div>



          </div>

          <div class="footer__column footer__column--links">


            <div class="footer__column-title" data-footer-column-title>
              La marque
            </div>


            <ul class="footer__column-links">
              @foreach($fones as $fone)
              <li><a href="{{url('/')}}/page/{{$fone->model}}" title="{{$fone->name}}">{{$fone->name}}</a></li>
              @endforeach
            </ul>
            <a href="#" target="_blank">
              <img src="" data-src="" data-widths="[300]" data-ratio="container" data-sizes="auto"
                class="lazyload footer__column-logo" alt="" />
            </a>

          </div>

          <div class="footer__column footer__column--links">

            <div class="footer__column-title" data-footer-column-title>
              Service consommateurs
            </div>
            <ul class="footer__column-links">
              @foreach($ftows as $ftow)
              <li><a href="{{url('/')}}/page/{{$ftow->model}}" title="{{$ftow->name}}">{{$ftow->name}}</a></li>
              @endforeach
            </ul>



          </div>

          <div class="footer__column footer__column--links">



            <ul class="footer__column-links">

            </ul>



          </div>

          <div class="footer__column footer__column--signature">


            <div class="footer__column-signature">
              <img src="{{ url('/')}}/s3.png">
            </div>


          </div>

        </div>
      </div>



      <div class="footer__copyright">
        © 2023 Algovita.com
      </div>

    </footer>


  </div>
  <!--mobil menu-->
  <div id="shopify-section-offcanvas" class="shopify-section shopify-section--offcanvas">
    <div class="offcanvas" data-section-id="offcanvas" data-section-type="offcanvas">

      <div class="offcanvas__panel">
        <div class="offcanvas__header"><a class="offcanvas__logo" href="{{url('/')}}" title="Algovita"><img
              src="{{url('/')}}/s3.png" data-src="{{url('/')}}/s3.png" data-widths="[300, 600]" data-ratio="container"
              data-sizes="auto" class="lazyload" alt="Algovita" /></a>
          <div class="offcanvas__languages"></div>
          <span class="offcanvas__close">
            <span class="icon-cross"></span>
          </span>
        </div>

        <div class="offcanvas__content">
          <nav class="offcanvas__nav" style="text-transform: capitalize;">
            <ul class="offcanvas__nav-primary">
              <li class="offcanvas__nav-item ">
                <a href="{{url('/')}}">Accueil</a>
              </li>
              <li class="offcanvas__nav-item offcanvas__nav-item--has-submenu ">
                <a href="#">Nos produits</a>
                <ul class="offcanvas__nav-item-submenu">
                  <li class="offcanvas__nav-subitem offcanvas__nav-subitem--back">
                    <a href="#">Nos produits</a>
                  </li>
                  @foreach($types as $type)
                  @if($type->isProduct == 1)
                  <li class="offcanvas__nav-subitem">
                    <a href="{{url('/')}}/packs-coffrets">{{$type->name}}</a>
                  </li>
                  @else
                  <li class="offcanvas__nav-subitem">
                    <a href="{{url('/')}}/products/{{$type->name}}">{{$type->name}}</a>
                  </li>
                  @endif
                  @endforeach
                </ul>
              </li>
              <li class="offcanvas__nav-item offcanvas__nav-item">
                <a href="{{url('/')}}/packs-coffrets">Nos packs</a>
              </li>
              @foreach($categories as $categorie)
              <li class="offcanvas__nav-item offcanvas__nav-item--has-submenu ">
                <a href="{{url('/')}}/gammes/{{$categorie->name}}">{{$categorie->name}}</a>

                <ul class="offcanvas__nav-item-submenu">
                  <li class="offcanvas__nav-subitem offcanvas__nav-subitem--back">
                    <a href="#">{{$categorie->name}}</a>
                  </li>
                  @foreach($categorie->gammes as $gamme)
                   @if(($gamme->products->count() > 0 && $gamme->hidden != 1) || ($gamme->packs->count() > 0 && $gamme->hidden != 1))
                  <li class="offcanvas__nav-subitem">
                    <a href="{{url('/')}}/gammes/{{$categorie->name}}/{{$gamme->name}}">{{$gamme->name}}</a>
                  </li>
                    @endif
                  @endforeach
                </ul>
              </li>
              @endforeach

              <li class="offcanvas__nav-item offcanvas__nav-item--has-submenu ">
                <a href="#">Diagnostic de peau</a>
                <ul class="offcanvas__nav-item-submenu">
                  <li class="offcanvas__nav-subitem offcanvas__nav-subitem--back">
                    <a href="#">Diagnostic de peau</a>
                  </li>
                  @foreach($skintypes as $skintype)
                  <li class="offcanvas__nav-subitem">
                    <a href="{{url('/')}}/skintypes/{{$skintype->name}}">{{$skintype->name}}</a>
                  </li>
                  @endforeach
                  <li class="offcanvas__nav-subitem">
                    <a href="{{url('/')}}/rendezvous" title="Rendez vous de diagnostic de peau">Rendez vous de
                      diagnostic de peau</a>
                  </li>
                </ul>

              </li>
              <li class="offcanvas__nav-item offcanvas__nav-item--has-submenu ">
                <a href="#">Conseils d'experts</a>
                <ul class="offcanvas__nav-item-submenu">
                  <li class="offcanvas__nav-subitem offcanvas__nav-subitem--back">
                    <a href="">Conseils d'experts</a>
                  </li>
                  @foreach($blogs as $blog)
                  <li>
                    <a href="{{url('/')}}/conseils-experts/{{$blog->titre}}"
                      title="{{$blog->titre}}">{{$blog->titre}}</a>
                  </li>
                  @endforeach

                </ul>
              </li>
              <li class="offcanvas__nav-item offcanvas__nav-item--has-submenu ">
                <a href="#">La marque</a>

                <ul class="offcanvas__nav-item-submenu">
                  <li class="offcanvas__nav-subitem offcanvas__nav-subitem--back">
                    <a href="">La marque</a>
                  </li>
                  <li>
                    <a href="{{url('/')}}/our-history" title="Apropos">Notre histoire</a>
                  </li>
                  <li>
                    <a href="{{url('/')}}/page/Apropos" title="Apropos">Apropos</a>
                  </li>

                </ul>

              </li>

              <li class="offcanvas__nav-item offcanvas__nav-item--has-submenu ">
                <a href="#">Service client</a>

                <ul class="offcanvas__nav-item-submenu">
                  <li class="offcanvas__nav-subitem offcanvas__nav-subitem--back">
                    <a href="#">Service client</a>
                  </li>
                  @foreach($ftows as $ftow)
                  <li class="offcanvas__nav-subitem">
                    <a href="{{url('/')}}/page/{{$ftow->model}}" title="{{$ftow->name}}">{{$ftow->name}}</a>
                  </li>
                  @endforeach
                </ul>

              </li>

            </ul>
            <ul>
              <li class="offcanvas__nav-item offcanvas__nav-item--has-icon">
                <a href="{{url('/')}}/user/profile" title="Mon compte">
                  <span class="icon-user"></span> Mon compte
                </a>
              </li>
              <li class="offcanvas__nav-item offcanvas__nav-item--has-icon" title="Nos boutiques">
                <a href="{{url('/')}}/shops">
                  <span class="icon-pin"></span> Nos boutiques
                </a>
              </li>
              <li class="offcanvas__nav-item offcanvas__nav-item--has-icon">
                <a href="{{url('/')}}/recherche" title="recherche">
                  <span class="icon-search"></span> Recherche
                </a>
              </li>
              <li class="offcanvas__nav-item offcanvas__nav-item--has-icon" title="Nos boutiques">
                <a href="{{url('/')}}/partners">
                  <span class="icon-svg"><svg fill="#041f42" height="20px" width="20px" version="1.1" id="Layer_1" xmlns="http://www.w3.org/2000/svg" xmlns:xlink="http://www.w3.org/1999/xlink" viewBox="0 0 511.996 511.996" xml:space="preserve" stroke="#041f42"><g id="SVGRepo_bgCarrier" stroke-width="0"></g><g id="SVGRepo_tracerCarrier" stroke-linecap="round" stroke-linejoin="round"></g><g id="SVGRepo_iconCarrier"> <g> <g> <g> <path d="M213.347,341.329c0,6.4,5.653,11.52,12.267,10.56c5.333-0.747,9.067-5.547,9.067-10.88v-64.64 c75.52-8.853,138.56-79.36,138.667-158.933c0-5.973-4.693-10.773-10.667-10.773h-288c-5.867,0-10.667,4.8-10.667,10.667 c0,83.413,69.227,156.48,149.333,159.68V341.329z M85.773,127.996h265.813c-5.653,69.333-65.28,128-132.907,128 S91.427,197.329,85.773,127.996z"></path> <path d="M266.36,490.662h-31.68v-53.013c0-5.333-3.84-10.133-9.067-10.88c-6.613-0.96-12.267,4.16-12.267,10.56v53.333h-31.68 c-5.333,0-10.133,3.84-10.88,9.067c-0.96,6.613,4.16,12.267,10.56,12.267h85.333c6.4,0,11.52-5.653,10.56-12.267 C276.493,494.502,271.693,490.662,266.36,490.662z"></path> <path d="M422.413,61.329C374.093,5.436,269.027-0.964,210.787,0.102c-14.507,0.32-34.027,2.987-44.16,14.293 c-4.8,5.227-7.147,12.267-6.507,19.307c0.533,9.493,5.013,18.347,12.267,24.427c12.8,10.88,35.2,14.827,68.16,11.947 c45.547-3.947,81.28-29.653,90.027-36.587c30.08,8,57.813,21.013,75.733,41.707c17.92,20.693,23.893,46.507,18.56,79.04 c-20.053,120.853-143.787,133.333-149.013,133.76c-5.867,0.213-10.453,5.227-10.24,11.093c0.213,5.867,5.227,10.453,11.093,10.24 c0.32,0,0.64,0,0.96,0c1.493-0.107,145.387-14.187,168.107-151.467C452.28,119.142,444.387,86.716,422.413,61.329z M238.733,48.742c-33.28,2.88-46.933-2.24-52.587-6.933c-2.88-2.453-4.693-5.973-4.8-9.813c-0.213-1.173,0.213-2.453,1.067-3.307 c3.733-4.053,15.253-7.04,28.8-7.253c3.733-0.107,7.573-0.107,11.627-0.107c22.827,0,50.88,1.28,78.933,5.973 C287.16,35.942,264.547,46.609,238.733,48.742z"></path> <path d="M244.92,378.769c-68.053-4.16-81.387-20.907-83.947-27.947c-5.44-14.613,13.653-33.707,13.867-33.92 c4.267-4.053,4.373-10.88,0.32-15.04c-4.053-4.267-10.88-4.373-15.04-0.32c-1.173,1.173-29.44,28.693-19.2,56.64 c8.96,24.533,42.56,38.187,102.72,41.92c58.347,3.52,72.213,18.24,75.413,26.773c5.76,15.68-13.12,38.613-20.16,45.44 c-4.16,4.16-4.16,10.987,0.107,15.04c4.053,4.053,10.56,4.16,14.72,0.32c3.84-3.627,36.907-36.693,25.387-68.16 C330.147,395.409,299.32,382.182,244.92,378.769z"></path> </g> </g> </g> </g></svg></span> Nos partenaires
                </a>
              </li>
              <li class="offcanvas__nav-item offcanvas__nav-item--has-icon" title="Nos boutiques">
                <a href="{{url('/')}}/rendezvous">
                  <span class="icon-svg"><svg fill="#041f42" width="20px" height="20px" viewBox="0 0 1024 1024" xmlns="http://www.w3.org/2000/svg"><g id="SVGRepo_bgCarrier" stroke-width="0"></g><g id="SVGRepo_tracerCarrier" stroke-linecap="round" stroke-linejoin="round"></g><g id="SVGRepo_iconCarrier"><path d="M266.815 537.708c0 22.62-18.34 40.96-40.96 40.96s-40.96-18.34-40.96-40.96 18.34-40.96 40.96-40.96 40.96 18.34 40.96 40.96zm182.77 0c0 22.62-18.34 40.96-40.96 40.96s-40.96-18.34-40.96-40.96 18.34-40.96 40.96-40.96 40.96 18.34 40.96 40.96zm182.775 0c0 22.62-18.34 40.96-40.96 40.96s-40.96-18.34-40.96-40.96 18.34-40.96 40.96-40.96 40.96 18.34 40.96 40.96zm182.77 0c0 22.62-18.34 40.96-40.96 40.96s-40.96-18.34-40.96-40.96 18.34-40.96 40.96-40.96 40.96 18.34 40.96 40.96zM266.815 679.347c0 22.62-18.34 40.96-40.96 40.96s-40.96-18.34-40.96-40.96 18.34-40.96 40.96-40.96 40.96 18.34 40.96 40.96zm182.77 0c0 22.62-18.34 40.96-40.96 40.96s-40.96-18.34-40.96-40.96 18.34-40.96 40.96-40.96 40.96 18.34 40.96 40.96zm182.775 0c0 22.62-18.34 40.96-40.96 40.96s-40.96-18.34-40.96-40.96 18.34-40.96 40.96-40.96 40.96 18.34 40.96 40.96zm182.77 0c0 22.62-18.34 40.96-40.96 40.96s-40.96-18.34-40.96-40.96 18.34-40.96 40.96-40.96 40.96 18.34 40.96 40.96zM266.815 820.988c0 22.62-18.34 40.96-40.96 40.96s-40.96-18.34-40.96-40.96 18.34-40.96 40.96-40.96 40.96 18.34 40.96 40.96zm182.77 0c0 22.62-18.34 40.96-40.96 40.96s-40.96-18.34-40.96-40.96 18.34-40.96 40.96-40.96 40.96 18.34 40.96 40.96zm182.775 0c0 22.62-18.34 40.96-40.96 40.96s-40.96-18.34-40.96-40.96 18.34-40.96 40.96-40.96 40.96 18.34 40.96 40.96zm182.77 0c0 22.62-18.34 40.96-40.96 40.96s-40.96-18.34-40.96-40.96 18.34-40.96 40.96-40.96 40.96 18.34 40.96 40.96zM228.18 81.918v153.6c0 11.311 9.169 20.48 20.48 20.48s20.48-9.169 20.48-20.48v-153.6c0-11.311-9.169-20.48-20.48-20.48s-20.48 9.169-20.48 20.48zm528.09 0v153.6c0 11.311 9.169 20.48 20.48 20.48s20.48-9.169 20.48-20.48v-153.6c0-11.311-9.169-20.48-20.48-20.48s-20.48 9.169-20.48 20.48z"></path><path d="M890.877 137.517c33.931 0 61.44 27.509 61.44 61.44v703.375c0 33.931-27.509 61.44-61.44 61.44h-757.76c-33.931 0-61.44-27.509-61.44-61.44V198.957c0-33.931 27.509-61.44 61.44-61.44h757.76zm-757.76 40.96c-11.309 0-20.48 9.171-20.48 20.48v703.375c0 11.309 9.171 20.48 20.48 20.48h757.76c11.309 0 20.48-9.171 20.48-20.48V198.957c0-11.309-9.171-20.48-20.48-20.48h-757.76z"></path><path d="M575.03 338.288c0-33.93-27.51-61.44-61.44-61.44s-61.44 27.51-61.44 61.44c0 33.93 27.51 61.44 61.44 61.44s61.44-27.51 61.44-61.44zm40.96 0c0 56.551-45.849 102.4-102.4 102.4s-102.4-45.849-102.4-102.4c0-56.551 45.849-102.4 102.4-102.4s102.4 45.849 102.4 102.4z"></path></g></svg></span> Rendez-vous
                </a>
                </a>
              </li>
            </ul>
          </nav>
          <div class="offcanvas__currencies">
            <span class="mw-switcher"></span>
            <span class="offcanvas__currencies-arrow">
              <span class="icon-chevron-down"></span>
            </span>
          </div>
          <div class="offcanvas__socials">
            <a href="{{$info->instagram}}" title="Instagram" target="_blank">
              <span class="icon-instagram"></span>
            </a>
            <a href="{{$info->facebook}}" title="Facebook" target="_blank">
              <span class="icon-facebook"></span>
            </a>
          </div>
        </div>
      </div>

      <div class="offcanvas__overlay"></div>

    </div>


  </div>
  <!---mobile menu-->

  <!--cart-->
  <div class="shutter shutter--cart" id="mycart">
    <div class="shutter__overlay" data-shutter-close="true"></div>
    <form class="shutter__content">
      <div class="shutter__header">
        <div class="shutter__title"><ins>Votre panier</ins>
          <sub id="card-qte">
            @if(Session::has('count'))
            {{Session::get('count')}}
            @else
            {{ Cart::getTotalQuantity()}}
            @endif
          </sub>
        </div>
        <span id="closeCart" class="shutter__close" data-shutter-close="true">
          <span class="icon-cross"></span>
        </span>
      </div>
      <div class="shutter__body">
        <input type="hidden" name="attributes[cart_token]" value="" />
        @if(Session::has('cartItems'))
        @if(count(Session::get('cartItems')) > 0 ||Cart::getTotalQuantity() > 0)
        <div class="shutter__section shutter__section--products shutter__section--visible" id="viewer-shopping-cart">
          @foreach(Session::get('cartItems') as $itemcart)
          <div class="product product--line" rv-check-line="item" id="{{ $loop->index + 1 }}">
            <a rv-href="#" class="product__image" href="#">
              <img class="ls-is-cached lazyloaded" rv-src="{{url('/')}}/{{ $itemcart->attributes->image}}"
                rv-alt="{{url('/')}}/{{ $itemcart->attributes->image}}"
                src="{{url('/')}}/{{ $itemcart->attributes->image}}" alt="{{ $itemcart->name}}">
            </a>
            <div class="product__data">
              <div class="product__title" rv-html="item.product_title">{{ $itemcart->name }}</div>
              <div class="product__price" data-wg-notranslate="manual">
                <span class="product__price-total" rv-html="{{ $itemcart->price }}| price"><span class="mw-price"
                    data-mw-orig-price="{{ $itemcart->price }}" data-wg-notranslate="manual">{{ $itemcart->price
                    }}DT</span></span>
                <span class="product__price-unit" rv-class-visible="{{ $itemcart->quantity }} | gt 1">
                  (soit <span rv-text="{{ $itemcart->quantity }}">{{ $itemcart->quantity }}</span>x<span
                    rv-html="{{ $itemcart->price }} | price"><span class="mw-price"
                      data-mw-orig-price="{{ $itemcart->price }}" data-wg-notranslate="manual">{{ $itemcart->price
                      }}DT</span></span>)
                </span>
              </div>
            </div>
            <div class="product__actions">
              <div class="product__quantity-switcher">
                <span class="product__quantity-switcher-action"
                  onclick="updateRemoveCart('{{ $itemcart->id }}')">-</span>
                <span id="{{ $itemcart->id }}" class="product__quantity-switcher-value"
                  rv-text="{{ $itemcart->quantity }}" data-wg-notranslate="manual">{{ $itemcart->quantity }}</span>
                <span class="product__quantity-switcher-action" onclick="updateCart('{{ $itemcart->id }}')">+</span>
              </div>
              <div class="product__remove">
                <div class="product__remove-label" onclick="removeCart('{{ $itemcart->id }}',{{ $loop->index + 1 }})">
                  Supprimer</div>
              </div>
            </div>
          </div>
          @endforeach
        </div>
        <div class="shutter__section shutter__section--empty"
          rv-class-shutter__section--visible="cart.item_count | lt 1">
          <div class="shutter__section-text">
            Votre panier est vide : il est temps de le remplir !
          </div>
          <div class="shutter__section-actions">

          </div>
        </div>
        @else
        <div class="shutter__section shutter__section--products" id="viewer-shopping-cart">
        </div>
        <div class="shutter__section shutter__section--empty shutter__section--visible"
          rv-class-shutter__section--visible="cart.item_count | lt 1">
          <div class="shutter__section-text">
            Votre panier est vide : il est temps de le remplir !
          </div>
          <div class="shutter__section-actions">

          </div>
        </div>
        @endif
        @else
        <div class="shutter__section shutter__section--products" id="viewer-shopping-cart">
        </div>
        <div class="shutter__section shutter__section--empty shutter__section--visible"
          rv-class-shutter__section--visible="cart.item_count | lt 1">
          <div class="shutter__section-text">
            Votre panier est vide : il est temps de le remplir !
          </div>
          <div class="shutter__section-actions">

          </div>
        </div>
        @endif
      </div>
      @if( Cart::getTotal() > 0)
      <div class="shutter__footer shutter__footer--visible" rv-class-shutter__footer--visible="cart.item_count | gte 1">
        <a class="btn btn--secondary btn--block" href="{{url('/')}}/checkout" name="checkout">
          <span class="btn__label"><span id="viewer-price-total">
              @if(Session::has('total'))
              {{Session::get('total')}}
              @else
              {{ Cart::getTotal() }}
              @endif</span> - Valider ma commande</span>
        </a>
        <div class="shutter__footer-text">
          <strong>Les frais de livraison</strong>,et les remises calculées à l'étape suivante.
        </div>
      </div>
      @else
      <div class="shutter__footer" rv-class-shutter__footer--visible="cart.item_count | gte 1">
        <a class="btn btn--secondary btn--block" href="{{url('/')}}/checkout" name="checkout">
          <span class="btn__label"><span id="viewer-price-total">
              @if(Session::has('total'))
              {{Session::get('total')}}
              @else
              {{ Cart::getTotal() }}
              @endif</span> - Valider ma commande</span>
        </a>
        <div class="shutter__footer-text">
          <strong>Les frais de livraison</strong>,et les remises calculées à l'étape suivante.
        </div>
      </div>
      @endif
    </form>
  </div>
  <!--cart-->
  <script data-cfasync="false">
    (function (W, i, s, e, P, o, p) { W['WisePopsObject'] = P; W[P] = W[P] || function () { (W[P].q = W[P].q || []).push(arguments) }, W[P].l = 1 * new Date(); o = i.createElement(s), p = i.getElementsByTagName(s)[0]; o.defer = 1; o.src = e; p.parentNode.insertBefore(o, p) })(window, document, 'script', '{{ url(' / ')}}/loader.wisepops.com/get-loader53bc.js?v=1&amp;site=pEcPtyFBXm', 'wisepops');
  </script>

  <script src="https://owlcarousel2.github.io/OwlCarousel2/assets/vendors/jquery.min.js"></script>
  <script src="https://owlcarousel2.github.io/OwlCarousel2/assets/owlcarousel/owl.carousel.js"></script>
  <script src="https://unpkg.com/sweetalert/dist/sweetalert.min.js"></script>
  <script>
    var owl = $('.owl-carousel');
    owl.owlCarousel({
      margin: 10,
      loop: true,
      responsive: {
        0: {
          items: 1
        },
        600: {
          items: 2
        },
        1000: {
          items: 3
        }
      }
    })

  </script>

  <script type='text/javascript'>
    function openCart() {
      $("#mycart").addClass("shutter--visible");
    }
    $("#closeCart").click(function () {
      $("#mycart").removeClass("shutter--visible");
    });
    function addToCart(id) {
      var SITEURL = "{{ url('/') }}";
      var _token = $('meta[name="csrf-token"]').attr('content');
      $.ajax({
        type: "post",
        url: SITEURL + "/cart/add",
        data: { id: id, _token: _token },
        success: function (response) {
          $('.shutter__section--empty').removeClass("shutter__section--visible");
          updateCardView(response);
        },
        error: function (response) {
          //Do Something to handle error
          var errors = response.responseJSON;
          console.log("une erreur est survenue esseyer plus tard");
        }
      });
    }
    function updateCardView(response) {
      var j = 1;
      var total;
      total = response.cartTotal;
      total = total.toString().substring(0, 4);
      $('#card-qte').html(response.cartQte);
      $('#card-total').html(response.cartQte);
      $('#total-card').html(response.cartQte);
      $('#viewer-shopping-cart').empty();
      $.each(response.cartItems, function (i, item) {
        $('#viewer-shopping-cart').append('<div class="product product--line" rv-check-line="item" id=' + j + '><a rv-href="#" class="product__image" href="#"><img class="ls-is-cached lazyloaded" rv-src="' + "{{ url('/') }}/" + item.attributes.image + '" rv-alt="item.product_title" src="' + "{{ url('/') }}/" + item.attributes.image + '" alt="' + item.name + '"></a><div class="product__data"><div class="product__title" rv-html="' + item.name + '">' + item.name + '</div><div class="product__price" data-wg-notranslate="manual"><span class="product__price-total" rv-html="' + item.price + '"><span class="mw-price" data-mw-orig-price="' + item.price + '" data-wg-notranslate="manual">' + item.price + 'DT</span></span><span class="product__price-unit" rv-class-visible="' + item.quantity + ' | gt 1">(soit <span rv-text="' + item.quantity + '"> + item.quantity +</span>x<span rv-html="' + item.price + '"><span class="mw-price" data-mw-orig-price="' + item.price + '" data-wg-notranslate="manual">"' + item.price + '"DT</span></span>)</span></div></div><div class="product__actions"><div class="product__quantity-switcher"><span class="product__quantity-switcher-action" onclick="updateRemoveCart(\'' + item.id + '\')">-</span><span id="' + item.id + '"class="product__quantity-switcher-value" rv-text="' + item.quantity + '" data-wg-notranslate="manual">' + item.quantity + '</span><span class="product__quantity-switcher-action" onclick="updateCart(\'' + item.id + '\')">+</span></div><div class="product__remove"><div class="product__remove-label" onclick="removeCart(\'' + item.id + '\',' + j + ')">Supprimer</div></div></div></div>');
      });
      $('#viewer-shopping-cart').addClass("shutter__section--visible");
      $('.shutter__footer').addClass("shutter__footer--visible");

      $('#viewer-price-total').html('Sous-totale: ' + total + 'DT');
      openCart();
    }
    function updateCart(id) {
      qte = $('#' + id + '').html();
      qte++;
      var SITEURL = "{{ url('/') }}";
      var _token = $('meta[name="csrf-token"]').attr('content');
      $.ajax({
        type: "post",
        url: SITEURL + "/cart/update",
        data: { id: id, qte: qte, _token: _token },
        success: function (response) {
          $('#' + id + '').html(qte);
          var total;
          total = response.cartTotal;
          total = total.toString().substring(0, 4);
          $('#card-qte').html(response.cartQte);
          $('#card-total').html(response.cartQte);
          $('#total-card').html(response.cartQte);
          $('#viewer-price-total').html('Sous-totale: ' + total + 'DT');
        },
        error: function (response) {
          //Do Something to handle error
          var errors = response.responseJSO
          console.log("une erreur est survenue esseyer plus tard");
        }
      });
    }
    function updateRemoveCart(id) {
      qte = $('#' + id + '').html();
      if (qte > 1) {
        qte--;
        var SITEURL = "{{ url('/') }}";
        var _token = $('meta[name="csrf-token"]').attr('content');
        $.ajax({
          type: "post",
          url: SITEURL + "/cart/update-remove",
          data: { id: id, qte: qte, _token: _token },
          success: function (response) {
            $('#' + id + '').html(qte);
            $('#' + id + '').html(qte);
            var total;
            total = response.cartTotal;
            total = total.toString().substring(0, 4);
            $('#card-qte').html(response.cartQte);
            $('#card-total').html(response.cartQte);
            $('#total-card').html(response.cartQte);
            $('#viewer-price-total').html('Sous-totale: ' + total + 'DT');
          },
          error: function (response) {
            //Do Something to handle error
            var errors = response.responseJSO
            console.log("une erreur est survenue esseyer plus tard");
          }
        });
      }
    }
    function removeCart(id, index) {
      var SITEURL = "{{ url('/') }}";
      var _token = $('meta[name="csrf-token"]').attr('content');
      $.ajax({
        type: "post",
        url: SITEURL + "/cart/remove",
        data: { id: id, _token: _token },
        success: function (response) {
          var totalqte = response.cartQte;
          var total;
          total = response.cartTotal;
          total = total.toString().substring(0, 4);
          $('#card-qte').html(response.cartQte);
          $('#card-total').html(response.cartQte);
          $('#total-card').html(response.cartQte);
          $('#viewer-price-total').html('Sous-totale: ' + total + 'DT');
          $('#' + index + '').remove();
          if (totalqte == 0) {
            $('#viewer-shopping-cart').removeClass("shutter__section--visible");
            $('.shutter__footer').removeClass("shutter__footer--visible");
            $('.shutter__section--empty').addClass("shutter__section--visible");
          }

        },
        error: function (response) {
          //Do Something to handle error
          var errors = response.responseJSO
          console.log("une erreur est survenue esseyer plus tard");
        }
      });

    }
    function addToCartPack(id) {
      var SITEURL = "{{ url('/') }}";
      var _token = $('meta[name="csrf-token"]').attr('content');
      $.ajax({
        type: "post",
        url: SITEURL + "/cart/add/pack",
        data: { id: id, _token: _token },
        success: function (response) {
          $('.shutter__section--empty').removeClass("shutter__section--visible");
          updateCardView(response);
        },
        error: function (response) {
          //Do Something to handle error
          var errors = response.responseJSON;
          console.log("une erreur est survenue esseyer plus tard");
        }
      });
    }
    function addItemToCart(id) {
      var SITEURL = "{{ url('/') }}";
      qte = $('#' + id + '').html();
      var _token = $('meta[name="csrf-token"]').attr('content');
      $.ajax({
        type: "post",
        url: SITEURL + "/cart/add",
        data: { id: id, qte: qte, _token: _token },
        success: function (response) {
          $('.shutter__section--empty').removeClass("shutter__section--visible");
          updateCardView(response);
        },
        error: function (response) {
          //Do Something to handle error
          var errors = response.responseJSON;

          console.log("une erreur est survenue esseyer plus tard");
        }
      });
    }
    function addItemPackToCart(id) {
      var SITEURL = "{{ url('/') }}";
      qte = $('#' + id + '').html();
      var _token = $('meta[name="csrf-token"]').attr('content');
      $.ajax({
        type: "post",
        url: SITEURL + "/cart/add/pack",
        data: { id: id, qte: qte, _token: _token },
        success: function (response) {
          $('.shutter__section--empty').removeClass("shutter__section--visible");
          updateCardView(response);
        },
        error: function (response) {
          //Do Something to handle error
          var errors = response.responseJSON;

          console.log("une erreur est survenue esseyer plus tard");
        }
      });
    }
    $('#vip').on('click', function (event) {
      event.preventDefault();
      const url = $(this).attr('href');
      swal({
        title: 'vous souhaitez devenir un client privilégié ?',
        text: 'Cliquez sur le bouton oui pour confirmer votre demande',
        icon: 'info',
        buttons: ["Cancel", "Yes!"],
      }).then(function (value) {
        if (value) {
          var SITEURL = "{{ url('/') }}";
          var _token = $('meta[name="csrf-token"]').attr('content');
          $.ajax({
            type: "post",
            url: SITEURL + "/vip",
            data: { _token: _token },
            success: function (response) {
              addToCart(27);
            },
            error: function (response) {
              //Do Something to handle error
              var errors = response.responseJSON
            }
          });
        }
      });
    });
    $("#other").click(function () {
      const url = $(this).attr('href');
      swal({
        title: 'vous souhaitez devenir un client privilégié ?',
        text: 'Afin de bénéficier du statut privilégié merci de valider votre choix incluant la carte privilège (29 dt)',
        icon: 'info',
        buttons: ["Cancel", "Yes!"],
      }).then(function (value) {
        if (value) {
          var SITEURL = "{{ url('/') }}";
          var _token = $('meta[name="csrf-token"]').attr('content');
          $.ajax({
            type: "post",
            url: SITEURL + "/vip",
            data: { _token: _token },
            success: function (response) {
              addToCart(27);
            },
            error: function (response) {
              //Do Something to handle error
              var errors = response.responseJSON
            }
          });
        }
      });
    });    
  </script>
  <script>
    function myFunction(x) {
      if (x.matches) {
        $("#panier").removeClass("hide");
      } else {
        $("#panier").addClass("hide");
      }
    }

    var x = window.matchMedia("(max-width: 900px)")
    myFunction(x) // Call listener function at run time
    x.addListener(myFunction) // Attach listener function on state changes
  </script>
   
  @yield('footer-scripts')
</body>

</html>