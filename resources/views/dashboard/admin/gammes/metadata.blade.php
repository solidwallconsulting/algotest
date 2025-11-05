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
                                       <h4 class="card-title">Mettre à jour les métadonnées {{ $gamme->name }}</h4>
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
                                    <form method="POST" action="{{ url('/admin/gammes/metadata/'.$gamme->id) }}" enctype="multipart/form-data">
                                       <input type="hidden" name="_method" value="PUT">
							                  {{ csrf_field() }}
                                            <div class="row justify-content-center">
                                                <div class="form-group col-sm-12 col-lg-12">
                                                    <label for="fname">Titre</label>
                                                     <input type="text" class="form-control" name="meta_title" id="fname" placeholder="title" value="{{ $gamme->meta_title }}" required = "required">
											         <span class="text-danger">@error('meta_title'){{ $message }} @enderror</span>
                                                </div>
                                                <div class="form-group col-sm-12 col-lg-12">
                                                   <label for="fname">Méta description</label>
                                                   <textarea class="form-control" name="meta_description" required>{{ $gamme->meta_description }}</textarea>
											       <span class="text-danger">@error('meta_description'){{ $message }} @enderror</span>
                                                </div>
                                               <div class="form-group col-sm-12 col-lg-12">
                                                    <label for="fname">Model</label>
                                                     <input type="text" class="form-control" name="model" id="fname" placeholder="title" value="{{ $gamme->model }}" required = "required">
											         <span class="text-danger">@error('model'){{ $message }} @enderror</span>
                                                </div>
                                            </div>
									            <div class="row justify-content-center" style="margin: 10px;">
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
