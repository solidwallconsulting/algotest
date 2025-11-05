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
                           <h4 class="card-title">Mettre à jour type de peau</h4>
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
                        <form method="POST" action="{{ url('/admin/type-peaux/'.$skin->id) }}"
                           enctype="multipart/form-data">
                           <input type="hidden" name="_method" value="PUT">
                           {{ csrf_field() }}
                           <div class="row justify-content-center">
                              <div class="form-group col-sm-12 col-lg-12">
                                 <label for="fname">Titre</label>
                                 <input type="text" class="form-control" name="name" id="fname" placeholder="Nom"
                                    value="{{ $skin->name }}" required="required">
                                 <span class="text-danger">@error('name'){{ $message }} @enderror</span>
                              </div>
                              <div class="form-group col-sm-12 col-lg-12">
                                 <label for="fname">model</label>
                                 <input type="text" class="form-control" name="model" value="{{ $skin->model }}" placeholder="Model" required="required">
                                 <span class="text-danger">@error('model'){{ $message }} @enderror</span>
                              </div>
                              <div class="form-group col-sm-12 col-lg-12">
                                 <label for="fname">Description</label>
                                 <textarea class="form-control" name="description"
                                    id="summernote">{{ $skin->description }}</textarea>
                                 <span class="text-danger">@error('description'){{ $message }} @enderror</span>
                              </div>
                              <div class="form-group col-sm-12 col-lg-12">
                                 <label for="fname">Ordre</label>
                                 <select class="form-control" id="exampleFormControlSelect2" name="trie" required>
                                    <option value="">selectionner l'ordre</option>
                                    @foreach($nums as $num)
                                    <option value="{{$loop->index + 1 }}" {{$skin->trie == $loop->index + 1  ?
                                       'selected' : ''}}>{{$loop->index + 1 }}</option>
                                    @endforeach
                                 </select>
                              </div>
                              <div class="form-group col-sm-12 col-lg-12">
                                 <div class="custom-file">
                                    <input type="file" class="custom-file-input" id="evt_image" name="image">
                                    <label class="custom-file-label" for="customFile">Chosire une image
                                       (png,jpg,jpeg)</label>
                                 </div>
                                 <span class="text-danger">@error('image'){{ $message }} @enderror</span>
                              </div>
                              <div class="row justify-content-center">
                                 @if($skin->image == null)
                                 <img src="{{ url('/') }}/soft/images/placeholder.png" id="evt-img-tag" width="200px" />
                                 @else
                                 <img src="{{url('/')}}/{{$skin->image}}" id="evt-img-tag" width="200px" />
                                 @endif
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