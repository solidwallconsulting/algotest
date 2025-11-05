@extends('dashboard.admin.index')
@section('content')
<div class="container-fluid">
   <div class="row justify-content-center">
      <div class="col-lg-8">
         <div class="iq-edit-list-data">
            <div class="tab-content">
               <div class="tab-pane fade active show" id="personal-information" role="tabpanel">
                  <div class="iq-card">
                     <div class="iq-card-header d-flex justify-content-center">
                        <div class="iq-header-title">
                           <h4 class="card-title">Mise à jour video produit {{ $product->name }}</h4>
                        </div>
                     </div>
                     <div class="iq-card-body">
                        @foreach (['danger', 'warning', 'success', 'info'] as $message)
                        @if(Session::has($message))
                        <div class="alert alert-{{ $message }}">
                           <p>{{ Session::get($message) }}</p>
                        </div>
                        @endif
                        @endforeach
                        <form method="POST" action="{{ url('/admin/products/video/'.$product->id) }}" enctype="multipart/form-data">
                           <input type="hidden" name="_method" value="PUT">
                           {{ csrf_field() }}
                           <div class="row justify-content-center">
                              <div class="form-group col-sm-12 col-lg-12" id="videofile">
                                <label>Sélectionnez une vidéo mp4</label>
                                 <div class="custom-file">
                                    <input type="file" class="custom-file-input" id="evt_video" name="video" accept="video/mp4">
                                    <label class="custom-file-label" for="customFile" id="label_video">{{ $product->video}}</label>
                                 </div>
                                 <span class="text-danger">@error('video'){{ $message }} @enderror</span>
                              </div>
                              <div class="form-group col-sm-12 col-lg-12" id="imagefile">
                                 <label>Sélectionnez une image de couverture</label>
                                 <div class="custom-file">
                                    <input type="file" class="custom-file-input" id="evt_image" name="image" accept="image/png,image/jpg,image/jpeg">
                                    <label class="custom-file-label" for="customFile">{{ $product->couverture }}</label>
                                 </div>
                                 <span class="text-danger">@error('image'){{ $message }} @enderror</span>
                              </div>
                              <div class="row justify-content-center prev">
                                 @if($product->couverture == null)
                                 <img src="{{ url('/') }}/soft/images/placeholder.png" id="evt-img-tag" width="200px" />
                                 @else
                                 <img src="{{url('/')}}/{{$product->couverture}}" id="evt-img-tag" width="200px" />
                                 @endif
                              </div>

                           </div>
                           <div class="row justify-content-center">
                              <button type="submit" class="btn btn-primary mr-2">Enregistrer</button>
                              <button type="reset" class="btn iq-bg-danger">Annuler</button>
                           </div>
                        </form>
                     </div>
                  </div>
               </div>
            </div>
         </div>
      </div>
   </div>
</div>
</div>
</div>
@endsection