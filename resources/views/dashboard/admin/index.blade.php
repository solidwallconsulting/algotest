<!doctype html>
<html lang="en">
   <head>
      <!-- Required meta tags -->
      <meta charset="utf-8">
      <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
      <title>Algovita Dashbord</title>
      <!-- Favicon -->
      <link rel="shortcut icon" href="{{asset('logo.png')}}"/>
      <!-- Bootstrap CSS -->
      <link rel="stylesheet" href="{{asset('/soft/css/bootstrap.min.css')}}">
      <!-- Typography CSS -->
      <link rel="stylesheet" href="{{asset('/soft/css/typography.css')}}">
      <!-- Style CSS -->
      <link rel="stylesheet" href="{{asset('/soft/css/style.css')}}">
      <!-- Responsive CSS -->
      <link rel="stylesheet" href="{{asset('/soft/css/responsive.css')}}">
       <!-- summernote -->
       <link href="https://cdn.jsdelivr.net/npm/summernote@0.8.18/dist/summernote.min.css" rel="stylesheet">
       <!-- mapbox-->
       <script src="https://api.tiles.mapbox.com/mapbox-gl-js/v2.8.1/mapbox-gl.js"></script>
       <link
        href="https://api.tiles.mapbox.com/mapbox-gl-js/v2.8.1/mapbox-gl.css"
        rel="stylesheet"
      />
      <script src="https://api.mapbox.com/mapbox-gl-js/plugins/mapbox-gl-geocoder/v4.7.0/mapbox-gl-geocoder.min.js"></script>
      <link rel="stylesheet" href="https://api.mapbox.com/mapbox-gl-js/plugins/mapbox-gl-geocoder/v4.7.0/mapbox-gl-geocoder.css" type="text/css"
      />
      <!-- select2 -->
      <link href="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/css/select2.min.css" rel="stylesheet" />
      <style>
      .select2-container .select2-selection--multiple {
         height: 110px !important;
         background-color: #fff;
         border: 1px solid #aaa;
         border-radius: 4px;
         height: 45px;
         line-height: 45px;
         background: #e9edf4;
         border: 0px solid #d7dbda;
         font-size: 14px;
         color: #777D74;}
      .select2-selection--multiple:before {
        content: "";
        position: absolute;
        right: 7px;
        top: 42%;
        border-top: 5px solid #888;
        border-left: 4px solid transparent;
        border-right: 4px solid transparent;
      }
      .select2-container--default .select2-selection--single {
         background-color: #fff;
         border: 1px solid #aaa;
         border-radius: 4px;
         height: 45px;
         line-height: 45px;
         background: #e9edf4;
         border: 0px solid #d7dbda;
         font-size: 14px;
         color: #777D74;
      }
      </style>
   </head>
   <body>
      <!-- loader Start -->
      <div id="loading">
         <div id="loading-center">
            <div class="loader">
               <div class="cube">
                  <div class="sides">
                     <div class="top"></div>
                     <div class="right"></div>
                     <div class="bottom"></div>
                     <div class="left"></div>
                     <div class="front"></div>
                     <div class="back"></div>
                  </div>
               </div>
            </div>
         </div>
      </div>
      <!-- loader END -->
      <!-- Wrapper Start -->
      <div class="wrapper">
         <!-- Sidebar  -->
         <div class="iq-sidebar">
            <div class="iq-sidebar-logo d-flex justify-content-between">
               <a href="/">
               <img src="{{asset('/s3.png')}}" class="img-fluid" alt="">
                    
               </a>
               <div class="iq-menu-bt align-self-center">
                  <div class="wrapper-menu">
                     <div class="line-menu half start"></div>
                     <div class="line-menu"></div>
                     <div class="line-menu half end"></div>
                  </div>
               </div>
            </div>
            <div id="sidebar-scrollbar">
               <nav class="iq-sidebar-menu">
                  <ul id="iq-sidebar-toggle" class="iq-menu">
                     <li class="iq-menu-title"><i class="ri-separator"></i><span>Administration</span></li>
                     <li class="{{ Request::is('admin/dashboard*') ? 'active' : '' }}">
                        <a href="{{ url('admin/dashboard')}}" class="iq-waves-effect collapsed"><i class="ri-home-4-line"></i><span>Dashboard</span></a>
                     </li>
                     <li class="{{ Request::is('admin/info*') ? 'active' : '' }}"><a href="{{ url('admin/info')}}"><i class="ri-settings-2-line"></i><span>paramètres du site</span></a></li>
                    <li class="iq-menu-title"><i class="ri-separator"></i><span>Produits</span></li> 
                    <li class="{{ Request::is('admin/sous-marques*') ? 'active' : '' }}">
                        <a href="{{ url('admin/sous-marques')}}" class="iq-waves-effect collapsed"><i class="ri-store-2-line"></i><span>sous-marques</span></a>
                     </li>
                    <li class="{{ Request::is('admin/gammes*') ? 'active' : '' }}">
                        <a href="{{ url('admin/gammes')}}" class="iq-waves-effect collapsed"><i class="ri-list-check"></i><span>Gammes</span></a>
                     </li>
                    <li class="{{ Request::is('admin/products*') ? 'active' : '' }}"><a href="{{ url('admin/products')}}" class="iq-waves-effect collapsed"><i class="ri-price-tag-3-line"></i><span>Produits</span></a> </li>  
                     <li> 
                     <li class="{{ Request::is('admin/packs*') ? 'active' : '' }}"><a href="{{ url('admin/packs')}}" class="iq-waves-effect collapsed"><i class="ri-price-tag-2-line"></i><span>Packs & Coffrets</span></a> </li>  
                     <li> 
                     <li class="{{ Request::is('admin/type-peaux*') ? 'active' : '' }}"><a href="{{ url('admin/type-peaux')}}" class="iq-waves-effect collapsed"><i class="ri-list-settings-line"></i><span>Type peaux</span></a> </li>  
                     <li class="{{ Request::is('admin/soins*') ? 'active' : '' }}"><a href="{{ url('admin/soins')}}" class="iq-waves-effect collapsed"><i class="ri-function-line"></i><span>Soins</span></a> </li> 
                     <li> 
                     <li class="iq-menu-title"><i class="ri-separator"></i><span>Protocole célèbre</span></li> 
                     <li class="{{ Request::is('admin/protocole-célèbre*') ? 'active' : '' }}"><a href="{{ url('admin/protocole-célèbre')}}" class="iq-waves-effect collapsed"><i class="ri-vip-line"></i><span>Contenu page principale</span></a> </li> 
                     <li class="{{ Request::is('admin/protocoles*') ? 'active' : '' }}"><a href="{{ url('admin/protocoles')}}" class="iq-waves-effect collapsed"><i class="ri-vip-line"></i><span>les protocoles</span></a> </li> 
                     <li class="{{ Request::is('admin/videos*') ? 'active' : '' }}"><a href="{{ url('admin/videos')}}" class="iq-waves-effect collapsed"><i class="ri-video-line"></i><span>Vidéos</span></a></li> 
                    
                     <li class="iq-menu-title"><i class="ri-separator"></i><span>Blogs</span></li> 
                       <li class="{{ Request::is('admin/blogs*') ? 'active' : '' }}"><a href="{{ url('admin/blogs')}}" class="iq-waves-effect collapsed"><i class="ri-newspaper-line"></i><span>Conseils d'experts</span></a> </li>
                       <li class="{{ Request::is('admin/articles*') ? 'active' : '' }}"><a href="{{ url('admin/articles')}}" class="iq-waves-effect collapsed"><i class="ri-article-line"></i><span>Article Mobile</span></a> </li>    
                     <li>
                     <li class="iq-menu-title"><i class="ri-separator"></i><span>Banniéres publicitaires</span></li> 
                     <li class="{{ Request::is('admin/sliders*') ? 'active' : '' }}"><a href="{{ url('admin/sliders')}}"><i class="ri-slideshow-2-line"></i><span>Sliders</span></a></li>
                     </li>
                     <li class="{{ Request::is('admin/pubs*') ? 'active' : '' }}"><a href="{{ url('admin/pubs')}}"><i class="ri-file-info-line"></i><span>Bande publicitaire</span></a></li>
                     </li>
                     <li class="{{ Request::is('admin/banners*') ? 'active' : '' }}"><a href="{{ url('admin/banners')}}"><i class="ri-image-line"></i><span>Bannières</span></a></li>
                     </li>    
                     <li>  
                     <li class="iq-menu-title"><i class="ri-separator"></i><span>Gestion des pages</span></li> 
                     <!---<li class="{{ Request::is('admin/pages') ? 'active' : '' }}"><a href="{{ url('admin/pages/1/edit')}}"><i class="ri-book-open-line"></i><span>A propos</span></a></li>--->
                     
                     <li class="{{ Request::is('admin/pages*') ? 'active' : '' }}"><a href="{{ url('admin/pages')}}"><i class="ri-book-open-line"></i><span>Pages</span></a></li>
                     </li>
                     <li class="{{ Request::is('admin/faqs*') ? 'active' : '' }}"><a href="{{ url('admin/faqs')}}"><i class="ri-information-line"></i><span>Faqs</span></a></li>
                     </li>
                      <li class="{{ Request::is('admin/comments*') ? 'active' : '' }}"><a href="{{ url('admin/comments')}}"><i class="ri-chat-1-line"></i><span>Commentaires</span></a></li>
                     </li>
                  </ul>
               </nav>
               <div class="p-3"></div>
            </div>
         </div>
         <!-- TOP Nav Bar -->
         <div class="iq-top-navbar">
            <div class="iq-navbar-custom">
               <div class="iq-sidebar-logo">
                  <div class="top-logo">
                     <a href="/admin/dashbord" class="logo">
                     <img src="{{asset('/s3.png')}}" class="img-fluid" alt="">
                     <span>Algovita</span>
                     </a>
                  </div>
               </div>
               <div class="navbar-breadcrumb">
                  <h5 class="mb-0">Dashboard</h5>
                  <nav aria-label="breadcrumb">
                     <ul class="breadcrumb">
                        <li class="breadcrumb-item active" aria-current="page">Algovita</li>
                     </ul>
                  </nav>
               </div>
               <nav class="navbar navbar-expand-lg navbar-light p-0">
                  <button class="navbar-toggler" type="button" data-toggle="collapse" data-target="#navbarSupportedContent" aria-controls="navbarSupportedContent" aria-expanded="false" aria-label="Toggle navigation">
                  <i class="ri-menu-3-line"></i>
                  </button>
                  <div class="iq-menu-bt align-self-center">
                     <div class="wrapper-menu">
                        <div class="line-menu half start"></div>
                        <div class="line-menu"></div>
                        <div class="line-menu half end"></div>
                     </div>
                  </div>
                  <div class="collapse navbar-collapse" id="navbarSupportedContent">
                     <ul class="navbar-nav ml-auto navbar-list">
                         <li class="nav-item">
                           <a href="{{ url('/admin/info')}}" class="search-toggle iq-waves-effect">
                              <i class="ri-settings-2-line"></i>
                              <span class="bg-danger dots"></span>
                           </a>
                        </li>
                        <!--<li class="nav-item">
                           <a href="#" class="search-toggle">
                              <i class="ri-notification-2-line"></i>
                           </a>
                        </li>-->
                        <li class="nav-item iq-full-screen"><a href="#" class="iq-waves-effect" id="btnFullscreen"><i class="ri-fullscreen-line"></i></a></li>
                     </ul>
                  </div>
                  <ul class="navbar-list">
                     <li>
                        <a href="#" class="search-toggle iq-waves-effect bg-primary text-white"><img src="{{asset('/soft/images/user/1.jpg')}}" class="img-fluid rounded" alt="user"></a>
                        <div class="iq-sub-dropdown iq-user-dropdown">
                           <div class="iq-card iq-card-block iq-card-stretch iq-card-height shadow-none m-0">
                              <div class="iq-card-body p-0 ">
                                 <div class="bg-primary p-3">
                                    <h5 class="mb-0 text-white line-height">{{ Auth::guard('admin')->user()->name }}</h5>
                                    <span class="text-white font-size-12">Connecté</span>
                                 </div>
                                 <a href="{{ url('/admin/profile/edit')}}" class="iq-sub-card iq-bg-primary-success-hover">
                                    <div class="media align-items-center">
                                       <div class="rounded iq-card-icon iq-bg-primary">
                                          <i class="ri-profile-line"></i>
                                       </div>
                                       <div class="media-body ml-3">
                                          <h6 class="mb-0 ">Mon profile</h6>
                                          <p class="mb-0 font-size-12">Modifier Détail Personnels.</p>
                                       </div>
                                    </div>
                                 </a>
                                 <a href="{{ url('/admin/setting') }}" class="iq-sub-card iq-bg-primary-danger-hover">
                                    <div class="media align-items-center">
                                       <div class="rounded iq-card-icon iq-bg-success">
                                          <i class="ri-account-box-line"></i>
                                       </div>
                                       <div class="media-body ml-3">
                                          <h6 class="mb-0 ">Paramétres</h6>
                                          <p class="mb-0 font-size-12">Gerer les paramétres de votre compte.</p>
                                       </div>
                                    </div>
                                 </a>
                                 <div class="d-inline-block w-100 text-center p-3">
                                    <a class="iq-bg-danger iq-sign-btn" href="{{ route('admin.logout') }}" role="button">Déconnexion<i class="ri-login-box-line ml-2"></i></a>
                                 </div>
                              </div>
                           </div>
                        </div>
                     </li>
                  </ul>
               </nav>
            </div>
         </div>
         <!-- TOP Nav Bar END -->
         <!-- Page Content  -->
         <div id="content-page" class="content-page">
           @yield('content')	
         </div>
      </div>
      <!-- Wrapper END -->
      <!-- Footer -->
      <footer class="bg-white iq-footer">
         <div class="container-fluid">
            <div class="row">
               
            </div>
         </div>
      </footer>
      <!-- Sign in END -->
      <!-- Optional JavaScript -->
      <!-- jQuery first, then Popper.js, then Bootstrap JS -->
      <script src="{{ asset('soft/js/jquery.min.js') }}"></script>
      <script src="{{ asset('soft/js/popper.min.js') }}"></script>
      <script src="{{ asset('soft/js/bootstrap.min.js') }}"></script>
      <!-- Appear JavaScript -->
      <script src="{{ asset('soft/js/jquery.appear.js') }}"></script>
      <!-- Countdown JavaScript -->
      <script src="{{ asset('soft/js/countdown.min.js') }}"></script>
      <!-- Counterup JavaScript -->
      <script src="{{ asset('soft/js/waypoints.min.js') }}"></script>
      <script src="{{ asset('soft/js/jquery.counterup.min.js') }}"></script>
      <!-- Wow JavaScript -->
      <script src="{{ asset('soft/js/wow.min.js') }}"></script>
      <!-- Apexcharts JavaScript -->
      <script src="{{ asset('soft/js/apexcharts.js') }}"></script>
      <!-- Slick JavaScript -->
      <script src="{{ asset('soft/js/slick.min.js') }}"></script>
      <!-- Select2 JavaScript -->
      <script src="{{ asset('soft/js/select2.min.js') }}"></script>
      <!-- Owl Carousel JavaScript -->
      <script src="{{ asset('soft/js/owl.carousel.min.js') }}"></script>
      <!-- Magnific Popup JavaScript -->
      <script src="{{ asset('soft/js/jquery.magnific-popup.min.js') }}"></script>
      <!-- Smooth Scrollbar JavaScript -->
      <script src="{{ asset('soft/js/smooth-scrollbar.js') }}"></script>
      <!-- Chart Custom JavaScript -->
      <script src="{{ asset('soft/js/chart-custom.js') }}"></script>
      <!-- Custom JavaScript -->
      <script src="{{ asset('soft/js/custom.js') }}"></script>
      <script src="{{ asset('soft/js/tabledynamic.js') }}"></script>
      <!-- Chart js -->
      <script src="https://cdnjs.cloudflare.com/ajax/libs/Chart.js/2.9.4/Chart.js"></script>
      <!-- Summernote -->
      <script src="https://cdn.jsdelivr.net/npm/summernote@0.8.18/dist/summernote.min.js"></script>
      <!-- Select2 -->
      <script src="https://cdn.jsdelivr.net/npm/select2@4.1.0-beta.1/dist/js/select2.min.js"></script>
      <!-- typeahead -->
      <script src="https://cdnjs.cloudflare.com/ajax/libs/bootstrap-3-typeahead/4.0.1/bootstrap3-typeahead.min.js"></script>
      <!-- mapbox -->
      <script src="{{ asset('soft/js/mapbox.js') }}"></script>
      <!-- sweetalert -->
      <script src="https://cdnjs.cloudflare.com/ajax/libs/sweetalert/2.1.0/sweetalert.min.js"></script>
      <!-- Chart Custom JavaScript -->
      <script type="text/javascript">
      $('.show_confirm').click(function(event) {
         var href = $(this).attr('href');
         event.preventDefault();
          swal({
              title: `Voulez-vous vraiment supprimer cet enregistrement ?`,
              text: "La suppression est une action irréversible",
              icon: "warning",
              buttons: true,
              dangerMode: true,
          })
          .then((willDelete) => {
            if (willDelete) {
               window.location.href = href;
            }
          });
      });
      </script>

      <script>
      $(document).ready(function(){
         $(".alert").delay(4000).slideUp(200, function() {
            $(this).alert('close');
         });   
         $('#summernote').summernote();  
         $('#exampleFormControlSelect2').select2({});
         $('.js-example-basic-multiple').select2({
          placeholder: "Sélectionnez une ou plusieurs options",
          disabled: false
         });
         $('.select2-multiple').select2({
            placeholder: "Sélectionnez une ou plusieurs options",
         });  
      });
      </script>
      <script>
         function readURL(input) {
            if (input.files && input.files[0]) {
             var reader = new FileReader();
             reader.onload = function (e) {
             $('#evt-img-tag').attr('src', e.target.result);
             }
             reader.readAsDataURL(input.files[0]);
             }      
         }
         $("#evt_image").change(function(){
           readURL(this);
         });
      </script>
      <script type="text/javascript">
         $(document).on('focus', '#search',  function(){
            var route = "{{ url('admin/autocomplete-search') }}";
            console.log(route);
            $('#search').typeahead({
               source:  function (query, process) {
                  return $.get(route, {term: query}, function (data) {
                     console.log(data);
                     return process(data); 
                  });
               }
            });
         });
         $(document).on('focus', '#searchPack',  function(){
            var route = "{{ url('admin/autocomplete-pack') }}";
            console.log(route);
            $('#searchPack').typeahead({
               source:  function (query, process) {
                  return $.get(route, {term: query}, function (data) {
                     console.log(data);
                     return process(data); 
                  });
               }
            });
         });
      </script>
      <script>
      $(document).ready(function(){
         $(document).on('change','.type',function(){ 
            var type=$(this).val();
            if(type == "image")
            { 
               $('#imagefile').css("visibility", "visible");
               $('.prev').css("visibility", "visible"); 
               $('#videofile').css("visibility", "hidden");
            }
            else{ 
               $('#videofile').css("visibility", "visible"); 
               $('#imagefile').css("visibility", "hidden");
               $('.prev').css("visibility", "hidden"); 
            } 
         });
      });
      </script>
      <script>
         var e = document.getElementById("exampleFormControlSelect2" );
         var strType = e.value; 
            if(strType == "image")
            { 
               $('#imagefile').css("visibility", "visible");
               $('.prev').css("visibility", "visible"); 
               $('#videofile').css("visibility", "hidden");
            }
            else{ 
               $('#videofile').css("visibility", "visible"); 
               $('#imagefile').css("visibility", "hidden");
               $('.prev').css("visibility", "hidden"); 
            } 
         $('#evt_video').on("change",function() {
          console.log("change video");
          var i = $('#label_video').clone();
          var file = $('#evt_video')[0].files[0].name;
          console.log(file);
          $('#label_video').text(file);
         });
      </script>

<script>
function previewImage(event, id) {
    const reader = new FileReader();
    reader.onload = function () {
        document.getElementById('preview-' + id).src = reader.result;
    };
    reader.readAsDataURL(event.target.files[0]);
}
</script>
      <script>
      
   document.addEventListener('DOMContentLoaded', function () {
      document.querySelectorAll('.upload-button').forEach(button => {
         button.addEventListener('click', function () {
            const id = this.dataset.id;
            document.querySelector(`.file-upload[data-id="${id}"]`).click();
         });
      });

      document.querySelectorAll('.file-upload').forEach(input => {
         input.addEventListener('change', function () {
            const id = this.dataset.id;
            const reader = new FileReader();

            reader.onload = function (e) {
               document.querySelector(`.profile-pic[data-id="${id}"]`).src = e.target.result;
            };

            if (this.files[0]) {
               reader.readAsDataURL(this.files[0]);
            }
         });
      });
   });
</script>


   </body>
</html>
