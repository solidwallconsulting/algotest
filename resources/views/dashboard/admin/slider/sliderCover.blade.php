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
                                       <h4 class="card-title">Mise à jour d'une bannière Image</h4>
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
								            <form method="POST" action="{{ url('/admin/banners/'.$banner->id) }}" enctype="multipart/form-data">
                                            <input type="hidden" name="_method" value="PUT">
							                  {{ csrf_field() }}
                                            <div class="row justify-content-center">
                                                <div class="form-group col-sm-12 col-lg-12">
                                                    <label for="fname">Titre</label>
                                                     <input type="text" class="form-control" name="titre" id="fname" placeholder="titre" value="{{ $banner->titre }}" required = "required" onkeypress='return ((event.charCode >= 65 && event.charCode <= 90) || (event.charCode >= 97 && event.charCode <= 122) || (event.charCode == 32))'>
											                    <span class="text-danger">@error('titre'){{ $message }} @enderror</span>
                                                </div>
                                                
                                                <div class="form-group col-sm-12 col-lg-12">
                                                   <label for="fname">Description</label>
                                                   <textarea class="form-control" name="description">{{ $banner->description }}</textarea>
											                   <span class="text-danger">@error('description'){{ $message }} @enderror</span>
                                                </div>
                                                <div class="form-group col-sm-12 col-lg-12">
                                                    <label for="fname">Lien</label>
                                                     <input type="text" class="form-control" name="link" id="fname" placeholder="Lien" value="{{ $banner->link }}">
                                                </div>
                                                <div class="form-group col-sm-12 col-lg-12">
                                                    <label for="fname">titre du bouton</label>
                                                     <input type="text" class="form-control" name="btntext" id="fname" placeholder="titre du bouton" value="{{ $banner->btntext }}" required>
                                                </div>
                                                
                                                <div class="form-group col-sm-12 col-lg-12" id="imagefile">
                                                    <div class="custom-file">
                                                     <input type="file" class="custom-file-input" id="evt_image" name="image" accept="image/png,image/jpg,image/jpeg">
                                                      <label class="custom-file-label" for="customFile">{{ $banner->image }}</label>
                                                    </div>
                                                 <span class="text-danger">@error('image'){{ $message }} @enderror</span>
                                                </div>
                                                <div class="row justify-content-center prev">
                                                  @if($banner->image == null)
                                                    <img src="{{ url('/') }}/soft/images/placeholder.png" id="evt-img-tag" width="200px"/>
                                                  @else
                                                     <img src="{{url('/')}}/{{$banner->image}}" id="evt-img-tag" width="200px"/>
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