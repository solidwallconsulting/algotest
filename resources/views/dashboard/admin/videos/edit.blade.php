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
                                       <h4 class="card-title">Mise à jour d'un vidéo</h4>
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
								            <form method="POST" action="{{ url('/admin/videos/'.$video->id) }}" enctype="multipart/form-data">
                                            <input type="hidden" name="_method" value="PUT">
							                  {{ csrf_field() }}
                                            <div class="row justify-content-center">
                                                <div class="form-group col-sm-12 col-lg-12">
                                                    <label for="fname">Titre</label>
                                                     <input type="text" class="form-control" name="name" id="fname" placeholder="Titre" value="{{ $video->name }}" required = "required">
											                   <span class="text-danger">@error('name'){{ $message }} @enderror</span>
                                                </div>
                                                <div class="form-group col-sm-12 col-lg-12">
                                                   <label for="fname">Description</label>
                                                   <textarea class="form-control" name="description"></textarea>
											                  <span class="text-danger">@error('description'){{ $message }} @enderror</span>
                                                </div>
                                                <div class="form-group col-sm-12 col-lg-12">
                                                    <label for="fname">Lien vidéo</label>
                                                   <input type="text" class="form-control" name="link" id="fname" placeholder="Lien" value="{{ $video->link }}" required>
                                                </div>
                                                <div class="form-group col-sm-12 col-lg-12">
                                                <label for="exampleFormControlSelect1">Protocole</label>
                                 <select class="form-control" id="exampleFormControlSelect1" name="protocole_id">
                                   @foreach($protocoles as $protocole)
                                    <option value="{{ $protocole->id}}">{{ $protocole->name}}</option>
                                    @endforeach
                                 </select>
                                                </div>
                                                <div class="form-group col-sm-12 col-lg-12">
                                                    <div class="custom-file">
                                                     <input type="file" class="custom-file-input" id="evt_image" name="image" accept="image/png,image/jpg,image/jpeg">
                                                      <label class="custom-file-label" for="customFile">{{ $video->image }}</label>
                                                    </div>
                                                 <span class="text-danger">@error('image'){{ $message }} @enderror</span>
                                                </div>
                                                <div class="row justify-content-center prev">
                                                  @if($video->image == null)
                                                    <img src="{{ url('/') }}/soft/images/placeholder.png" id="evt-img-tag" width="200px"/>
                                                  @else
                                                     <img src="{{url('/')}}/{{$video->image}}" id="evt-img-tag" width="200px"/>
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

