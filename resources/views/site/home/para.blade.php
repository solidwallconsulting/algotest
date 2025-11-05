@extends('site.index')
@section('content')

<div class="jumbotron">
  <div class="container">
    <h1 class="jumbotron__title"><ins>Nos partenaires</ins> 
    </h1>
  </div>
</div>

<div class="container container--mini" id="map" class="">
  <div>

  </div>

</div>
<div class="container" id="paraCard">

  <div id="shopify-section-contact-blocks" class="shopify-section">
    <div class="contact__blocks contact__blocks--2">
      <div class="cards">
        @foreach($partners as $partner)
        <div class="card card-1">
          <div class="card__icon"><i class="fas fa-bolt"></i>{{$partner->name}}</div>
          <p class="card__exit"><i class="fas fa-times"></i>
          </p>
          <h2 class="card__title">Adresse: {{$partner->adress}}
            <br>
            Téléphone:
            <br>
            {{$partner->tel}}
            /
            {{$partner->phone}}
          </h2>
          <p class="card__text">
          </p>
          <p class="card__apply">
            <a class="card__link" href="tel:+216{{$partner->tel}}">Contactez nous<i class="fas fa-arrow-right"></i></a>
          </p>
        </div>
        @endforeach
      </div>
    </div>
  </div>
</div>
 @endsection
  @section('footer-scripts')
  <script>
    mapboxgl.accessToken = 'pk.eyJ1Ijoid2Fzc2lsYWVsc2FnaGlyIiwiYSI6ImNsOXhwdnptbTBjdXczb3BmYnJwdTc2enEifQ.OSSVpNVw5b0fkReEaxb-Sg';

    const geojson = {
      'type': 'FeatureCollection',
      'features': [
        {
          'type': 'Feature',
          'geometry': {
            'type': 'Point',
            'coordinates': [10.8177211, 35.7716918]
          },
          'properties': {
            'title': 'Fleur des Champs Monastir',
            'description': 'Monastir 5000',
            'phones': '22861094/73502532'
          }
        },
        {
          'type': 'Feature',
          'geometry': {
            'type': 'Point',
            'coordinates': [10.8433057, 35.6903265]
          },
          'properties': {
            'title': 'Napolis Ksiba',
            'description': "Addresse: Rue de l'environnement ksibet el madiouni monastir,5031",
            'phones': '27 212 110/27 212 110'
          }
        },
        {
          'type': 'Feature',
          'geometry': {
            'type': 'Point',
            'coordinates': [10.2697388, 35.7684428]
          },
          'properties': {
            'title': 'Best Life Para',
            'description': "Address: Av. Moufida Bourguiba Monastir 50000",
            'phones': '25611881'
          }
        },
        {
          'type': 'Feature',
          'geometry': {
            'type': 'Point',
            'coordinates': [10.6021721, 35.8679572]
          },
          'properties': {
            'title': 'Biomarket',
            'description': "Addresse: Route Touristique, Hammam Sousse",
            'phones': '25404152 / 70038329 / 73274802'
          }
        },
        {
          'type': 'Feature',
          'geometry': {
            'type': 'Point',
            'coordinates': [10.7591128, 34.7314555]
          },
          'properties': {
            'title': 'Santé et beauté',
            'description': "Adresse: beb bhar imm intilaka bloc A4 3000 centre ville sfax",
            'phones': '53 280 517 / 50317517 / 29517517'
          }
        },
        {
          'type': 'Feature',
          'geometry': {
            'type': 'Point',
            'coordinates': [10.754938, 34.761519]
          },
          'properties': {
            'title': 'Para el becha sfax ( IsereMedical )',
            'description': "Adresse: Route Teniour Km 2.5 Sfax 3002",
            'phones': '21254280'
          }
        },
        {
          'type': 'Feature',
          'geometry': {
            'type': 'Point',
            'coordinates': [11.0506232, 35.5092715]
          },
          'properties': {
            'title': 'Coin Bio',
            'description': "Adresse: Av Habib Bourguiba Hiboun ,Mahdia , 5100",
            'phones': '24884193 / 28354429'
          }
        },
        {
          'type': 'Feature',
          'geometry': {
            'type': 'Point',
            'coordinates': [10.8505626, 33.8700918]
          },
          'properties': {
            'title': 'Bio Care Island',
            'description': "Adresse: Av Salah Ben Youssef Houmet Esouk Djerba 4180 Mednine",
            'phones': '28688528 / 75621219'
          }
        },
        {
          'type': 'Feature',
          'geometry': {
            'type': 'Point',
            'coordinates': [10.8584806, 33.8790637]
          },
          'properties': {
            'title': 'PharmAstuces',
            'description': "Adresse: Rue Habib Thameur complexe Hadji Houmt Souk Djerba,4180",
            'phones': '58730030'
          }
        },
        {
          'type': 'Feature',
          'geometry': {
            'type': 'Point',
            'coordinates': [10.723043,36.4548748]
          },
          'properties': {
            'title': 'HBR Medical',
            'description': "Adresse: Bir chalouf Nabeul,8000",
            'phones': '58970960 / 24701818'
          }
        },
        {
          'type': 'Feature',
          'geometry': {
            'type': 'Point',
            'coordinates': [10.2242131,36.772061]
          },
          'properties': {
            'title': 'S.T.D.E Vivez Nature',
            'description': "Adresse: 93 avenue Habib Bourguiba Mégrine 2033, TN",
            'phones': '93759990 / 71432063'
          }
        },
        {
          'type': 'Feature',
          'geometry': {
            'type': 'Point',
            'coordinates': [10.2336878, 36.7691355]
          },
          'properties': {
            'title': 'La source parfumée',
            'description': "33 Av Habib Bourguiba 2033 Megrine",
            'phones': '93500914'
          }
        },
        {
          'type': 'Feature',
          'geometry': {
            'type': 'Point',
            'coordinates': [10.2053366, 36.7151321]
          },
          'properties': {
            'title': 'Para-Diététique Bio',
            'description': "Adresse: 101 Avenue 20 mars El Mourouj 5 Ben Arous",
            'phones': '92 682 310'
          }
        },
        {
          'type': 'Feature',
          'geometry': {
            'type': 'Point',
            'coordinates': [10.2490419,36.7423034]
          },
          'properties': {
            'title': 'Pharma Bio',
            'description': "Adresse: Résidence Sarra Nouvelle Medina 3 Ben Arous Tunisie",
            'phones': '26 422 744'
          }
        },
        {
          'type': 'Feature',
          'geometry': {
            'type': 'Point',
            'coordinates': [10.2221226, 36.7545314]
          },
          'properties': {
            'title': 'Univers Paramédicale',
            'description': "Adresse: 7 rue Paris Centre Medical Rayen 2013 Ben Arous",
            'phones': '50 241 166'
          }
        },
        {
          'type': 'Feature',
          'geometry': {
            'type': 'Point',
            'coordinates': [10.2487299, 36.7460605]
          },
          'properties': {
            'title': 'Pharmacie Avicenne',
            'description': "Adresse: 29 Ave FAYCEL IBN ABDELAZIZ Nouvelle MEDINA، 2063",
            'phones': '71310034'
          }
        },
        {
          'type': 'Feature',
          'geometry': {
            'type': 'Point',
            'coordinates': [10.2044255, 36.7179431]
          },
          'properties': {
            'title': 'Sté Hydro-MedLine',
            'description': "Adresse: 06 avenue de Tchétchénie , 2074 El Mourouj",
            'phones': '22174711 / 96278624'
          }
        },
        
      ]
    };

    const map = new mapboxgl.Map({
      container: 'map',
      style: 'mapbox://styles/mapbox/light-v10',
      center: [10.181667, 36.806389],
      zoom: 7
    });

    // add markers to map
    for (const feature of geojson.features) {
      // create a HTML element for each feature
      const el = document.createElement('div');
      el.className = 'marker';

      // make a marker for each feature and add it to the map
      new mapboxgl.Marker(el)
        .setLngLat(feature.geometry.coordinates)
        .setPopup(
          new mapboxgl.Popup({ offset: 25 }) // add popups
            .setHTML(
              `<h3>${feature.properties.title}</h3><p>${feature.properties.description}</p><p>${feature.properties.phones}</p>`
            )
        )
        .addTo(map);
    }
  </script>
  @endsection