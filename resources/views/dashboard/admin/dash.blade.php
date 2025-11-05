@extends('dashboard.admin.index')

@section('content')
<div class="container-fluid">
   <div class="row">
      <div class="col-md-6 col-lg-3">
         <div class="iq-card iq-card-block iq-card-stretch iq-card-height overflow-hidden">
            <div class="iq-card-body pb-0">
               <div class="rounded-circle iq-card-icon iq-bg-primary"><i class="ri-product-hunt-line"></i></div>
               <span class="float-right line-height-6">Produits</span>
               <div class="clearfix"></div>
               <div class="text-center">
                  <h2 class="mb-0"><span class="counter">{{$produits->count()}}</span><span></span></h2>
               </div>
            </div>
            <div id="chart-1"></div>
         </div>
      </div>
      <div class="col-md-6 col-lg-3">
         <div class="iq-card iq-card-block iq-card-stretch iq-card-height overflow-hidden">
            <div class="iq-card-body pb-0">
               <div class="rounded-circle iq-card-icon iq-bg-warning"><i class="ri-building-2-fill"></i></div>
               <span class="float-right line-height-6">Sous marque</span>
               <div class="clearfix"></div>
               <div class="text-center">
                  <h2 class="mb-0"><span></span><span class="counter">{{$categories->count()}}</span></h2>
               </div>
            </div>
            <div id="chart-2"></div>
         </div>
      </div>
      <div class="col-md-6 col-lg-3">
         <div class="iq-card iq-card-block iq-card-stretch iq-card-height overflow-hidden">
            <div class="iq-card-body pb-0">
               <div class="rounded-circle iq-card-icon iq-bg-danger"><i class="ri-government-line"></i></div>
               <span class="float-right line-height-6">Gammes</span>
               <div class="clearfix"></div>
               <div class="text-center">
                  <h2 class="mb-0"><span class="counter">{{$gammes->count()}}</span><span></span></h2>
               </div>
            </div>
            <div id="chart-4"></div>
         </div>
      </div>
      <div class="col-md-6 col-lg-3">
         <div class="iq-card iq-card-block iq-card-stretch iq-card-height overflow-hidden">
            <div class="iq-card-body pb-0">
               <div class="rounded-circle iq-card-icon iq-bg-success"><i class="ri-newspaper-line"></i></div>
               <span class="float-right line-height-6">Blogs</span>
               <div class="clearfix"></div>
               <div class="text-center">
                  <h2 class="mb-0"><span class="counter">{{$bloges->count()}}</span><span></span></h2>
               </div>
            </div>
            <div id="chart-3"></div>
         </div>
      </div>
   </div>
   <!--Menus Mobile-->
   <div class="row">
      <div class="col-lg-12">
         <div class="iq-card iq-card-block iq-card-stretch iq-card-height">
            <div class="iq-card-body">
               <div class="iq-advance-course d-flex align-items-center justify-content-between">
                  <div class="left-block">
                     <div class="d-flex align-items-center">
                        <img src="{{asset('/soft/images/mobile.png')}}" width="100px" class="img-fluid">
                        <div class=" ml-3">
                           <h4 class="">Gestion application mobile</h4>
                           <p class="mb-0">Gerer les baniers, artciles et menus ...</p>
                        </div>
                     </div>
                  </div>
                  <div class="right-block position-relativ">
                     <img src="{{asset('/soft/images/page-img/34.png')}}"
                        class="img-fluid image-absulute image-absulute-1">
                     <img src="{{asset('/soft/images/page-img/35.png')}}"
                        class="img-fluid image-absulute image-absulute-2">
                  </div>
               </div>
            </div>
         </div>
      </div>
   </div>

   <div class="row">
    @foreach($menus as $menu)
        <div class="col-lg-4">
            <div class="iq-card">
                <div class="iq-card-header d-flex justify-content-between">
                    <div class="iq-header-title">
                        <h4 class="card-title">{{ $menu->name }}</h4>
                    </div>
                </div>
                <div class="iq-card-body">
                    <form method="POST" action="{{ url('/admin/menu-image/' . $menu->id) }}" enctype="multipart/form-data">
                        @csrf
                        <div class="text-center">
                            <img src="{{ $menu->image }}" alt="Image" 
                                 class="img-preview mb-2" 
                                 id="preview-{{ $menu->id }}"
                                 style="max-width: 100%; border-radius: 12px;">
                            <br>
                            <i class="ri-pencil-line" style="cursor:pointer; font-size: 20px;" 
                               onclick="document.getElementById('file-{{ $menu->id }}').click();"></i>
                            <input type="file" name="image" accept="image/*" 
                                   id="file-{{ $menu->id }}" class="d-none"
                                   onchange="previewImage(event, '{{ $menu->id }}')">
                        </div>
                        <div class="text-center mt-3">
                            <button type="submit" class="btn btn-primary">Enregistrer</button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    @endforeach
</div>
   <div class="row">
      <div class="col-lg-6">
         <div class="iq-card">
            <div class="iq-card-header d-flex justify-content-between">
               <div class="iq-header-title">
                  <h4 class="card-title">Les articles sur les types de peau pour l'application mobile</h4>
               </div>
               <div class="iq-card-header-toolbar d-flex align-items-center">

               </div>
            </div>
            <div class="iq-card-body">
               @foreach ($bloges as $bloge)
               <div class="row mt-4">
                  <div class="col-sm-10">
                     <div class="media-sellers">
                        <div class="media-sellers-img">
                           <img src="{{ url('/') }}/{{$bloge->image}}" class="mr-3 rounded" style="width:200px">
                        </div>
                        <div class="media-sellers-media-info">
                           <h5 class="mb-0 text-dark">{{$bloge->titre}}</h5>
                           <p class="mb-1">{!! \Illuminate\Support\Str::limit(strip_tags($bloge->description), $limit =
                              100, $end = '...') !!}</p>
                           <div class="sellers-dt">
                              <span class="font-size-12">mise à jour: <a href="#">{{$bloge->updated_at}} </a></span>
                           </div>
                        </div>
                     </div>
                  </div>

                  <div class="col-sm-2 text-center mt-3">
                     <a data-toggle="tooltip" data-placement="top" title="" data-original-title="Modifier"
                        href="{{url('/admin/articles/'.$bloge->id.'/edit')}}"><i class="ri-pencil-line"></i></a>
                  </div>
               </div>
               @endforeach
            </div>
         </div>
      </div>
      <!--Banner-->
      <div class="col-lg-6">
         <form method="POST" action="{{ url('/admin/image-update') }}" enctype="multipart/form-data">
            {{ csrf_field() }}
            <div class="iq-card">
               <div class="content-img" style="display: flex;justify-content: center;align-items: center;">
                  <div class="profile-img-edit" style="margin-top: 10px;">
                     <img class="profile-pic" src="{{ url('/') }}/{{$image->path}}" alt="banner mobile">
                     <div class="p-image">
                        <i class="ri-pencil-line upload-button"></i>
                        <input class="file-upload" name="image" type="file" accept="image/*">
                     </div>
                  </div>
               </div>
               <div class="iq-card-header d-flex justify-content-between">
                  <div class="iq-header-title">
                     <h4 class="card-title">Bannière mobile</h4>
                  </div>
                  <div class="iq-card-header-toolbar d-flex align-items-center">
                     <div class="dropdown">
                        <div class="" style="">
                           <button type="submit" class="btn btn-primary mb-3"><i
                                 class="ri-save-line mr-2"></i>Enregistrer</button>
                        </div>
                     </div>
                  </div>
               </div>
               <div class="iq-card-body">
                  <span class="font-size-16">Mise à jour le :</span>
                  <small class="text-muted mt-3 d-inline-block w-100">{{$image->updated_at}}</small>
               </div>
            </div>
         </form>
         <div class="iq-card">
            <div class="iq-card-body">
               <h3>Gestion des téléphones</h3>
               <button type="button" name="add" id="dynamic-ar-phone" class="btn btn-outline-success" style="float: right; margin-bottom: 10px;">Ajouter téléphone </button>
            
            <form method="POST" action="{{ url('/admin/phones/edit') }}">
               {{ csrf_field() }}
               <table class="table table-bordered" id="dynamicAddRemovephone">
                  <tr>
                     <th>Téléphone</th>
                     <th>Action</th>
                  </tr>
                  @if($phones->count() > 0)
                  @foreach($phones as $phone)
                  @if($loop->index == 0)
                  <tr>
                     <td>
                        <input type="text" name="addphoneInputFields[0][num]" class="form-control"
                           value="{{$phone->num}}" pattern="[0-9]{8}"
                           title="le numéro de téléphone doit comporter 8 chiffre" required />
                     </td>
                     <td>
                        <button type="button" id="dynamic-ar-phone"
                           class="btn iq-bg-danger btn-rounded btn-sm my-0 remove-input-field-phone">Supprimer</button>
                     </td>
                  </tr>
                  @else
                  <tr>
                     <td>
                        <input type="text" name="addphoneInputFields[{{ $loop->index }}][num]" class="form-control"
                           value="{{$phone->num}}" pattern="[0-9]{8}"
                           title="le numéro de téléphone doit comporter 8 chiffre" required />
                     </td>
                     <td>
                        <button type="button" id="dynamic-ar-phone"
                           class="btn iq-bg-danger btn-rounded btn-sm my-0 remove-input-field-phone">Supprimer</button>
                     </td>
                  </tr>
                  @endif
                  @endforeach
                  @else
                  <tr>
                     <td>
                        <input type="text" name="addphoneInputFields[0][num]" class="form-control" value=""
                           pattern="[0-9]{8}" title="le numéro de téléphone doit comporter 8 chiffre" required />
                     </td>
                     <td>
                        <button type="button" id="dynamic-ar-phone"
                           class="btn iq-bg-danger btn-rounded btn-sm my-0 remove-input-field-phone">Supprimer</button>
                     </td>
                  </tr>
                  @endif
               </table>
               <button type="submit" class="btn btn-primary mr-2">Enregistrer</button>
            </form>
            </div>
         </div>
      </div>
   </div>

   @endsection
   <!-- -->