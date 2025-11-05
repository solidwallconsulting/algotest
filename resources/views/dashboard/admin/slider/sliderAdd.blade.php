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
                                       <h4 class="card-title">Ajouter une bannière</h4>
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
								            <form method="POST" action="{{ url('/admin/sliders/create') }}" enctype="multipart/form-data">
							                  {{ csrf_field() }}
                                            <div class="row justify-content-center">
                                                <div class="form-group col-sm-12 col-lg-12">
                                                    <label for="fname">Titre</label>
                                                     <input type="text" class="form-control" name="titre" id="fname" placeholder="Titre" required = "required">
											         <span class="text-danger">@error('titre'){{ $message }} @enderror</span>
                                                </div>
                                                <div class="form-group col-sm-12 col-lg-12">
                                                    <label for="fname">Sous Titre</label>
                                                     <input type="text" class="form-control" name="subtitle" id="fname" placeholder="Sous Titre">
                                                </div>
                                                <div class="form-group col-sm-12 col-lg-12">
                                                   <label for="fname">Description</label>
                                                   <textarea class="form-control" name="description"></textarea>
											       <span class="text-danger">@error('description'){{ $message }} @enderror</span>
                                                </div>
                                                <div class="form-group col-sm-12 col-lg-12">
                                                    <label for="fname">Lien</label>
                                                     <input type="text" class="form-control" name="link" id="fname" placeholder="Lien">
                                                </div>
                                                <div class="form-group col-sm-12 col-lg-12">
                                                    <label for="fname">Order</label>
                                                     <input type="number" class="form-control" name="order" id="fname" placeholder="1">
                                                    <span class="text-danger">@error('order'){{ $message }} @enderror</span>
                                                </div>
                                                <div class="form-group col-sm-12 col-lg-12">
                                                   <label for="exampleFormControlSelect2">Type</label>
                                                   <select class="form-control type" id="exampleFormControlSelect2" name="type">
                                                     <option value="">Sélectionner un type</option>
										             <option value="image">image</option>
                                                     <option value="video">video</option>
                                                   </select>
                                                   <span class="text-danger">@error('type'){{ $message }} @enderror</span>
                                                </div>
                                                <div class="form-group col-sm-12 col-lg-12" id="videofile" style="visibility: hidden;">
                                                    <div class="custom-file">
                                                     <input type="file" class="custom-file-input" id="evt_video" name="video" accept="video/mp4">
                                                     <label class="custom-file-label" for="customFile" id="label_video">Chosire un video (mp4)</label>
                                                    </div>
                                                 <span class="text-danger">@error('video'){{ $message }} @enderror</span>
                                                </div>
                                                <div class="form-group col-sm-12 col-lg-12" id="imagefile" style="visibility: hidden;">
                                                    <div class="custom-file">
                                                     <input type="file" class="custom-file-input" id="evt_image" name="image" accept="image/png,image/jpg,image/jpeg" >
                                                      <label class="custom-file-label" for="customFile">Chosire une image (png,jpg,jpeg)</label>
                                                    </div>
                                                 <span class="text-danger">@error('image'){{ $message }} @enderror</span>
                                                </div>
                                                <div class="col-sm-12 col-lg-12 prev" style="visibility: hidden;">
                                                   <img src="{{ url('/') }}/soft/images/placeholder.png" id="evt-img-tag" width="200px"/>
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
