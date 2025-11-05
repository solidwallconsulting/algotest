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
                           <h4 class="card-title">Nouveau soin</h4>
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
                        <form method="POST" action="{{ url('/admin/soins/create') }}" enctype="multipart/form-data">
                           {{ csrf_field() }}
                           <div class="row justify-content-center">
                              <div class="form-group col-sm-12 col-lg-12">
                                 <label for="fname">Titre</label>
                                 <input type="text" class="form-control" name="name" placeholder="Nom" required="required">
                                 <span class="text-danger">@error('name'){{ $message }} @enderror</span>
                              </div>
                              <div class="form-group col-sm-12 col-lg-12">
                                 <label for="fname">model</label>
                                 <input type="text" class="form-control" name="model" placeholder="Model">
                                 <span class="text-danger">@error('model'){{ $message }} @enderror</span>
                              </div>
                              <div class="form-group col-sm-12 col-lg-12">
                                 <label for="fname">Type de soin</label>
                                 <select class="form-control" id="exampleFormControlSelect2" name="soin_id" required>
                                    <option value="">selectionner un type de soin</option>
                                    @foreach($soins as $s)
                                    <option value="{{$s->id}}">{{$s->name}}</option>
                                    @endforeach
                                 </select>
                              </div>
                              <div class="form-group col-sm-12 col-lg-12">
                                 <label for="fname">Ordre</label>
                                 <select class="form-control" id="exampleFormControlSelect2" name="trie" required>
                                    <option value="">selectionner l'ordre</option>
                                    @foreach($nums as $num)
                                    <option value="{{$loop->index + 1 }}">{{$loop->index + 1 }}</option>
                                    @endforeach
                                 </select>
                              </div>
                              <div class="form-group col-sm-12 col-lg-12">
                                 <div class="custom-file">
                                    <input type="file" class="custom-file-input" id="evt_image" name="image" accept="image/png, image/jpg, image/jpeg" required>
                                    <label class="custom-file-label" for="customFile">Chosire une image
                                       (png,jpg,jpeg)</label>
                                 </div>
                                 <span class="text-danger">@error('image'){{ $message }} @enderror</span>
                              </div>
                              <div class="row justify-content-center">
                                 <img src="{{ url('/') }}/soft/images/placeholder.png" id="evt-img-tag" width="200px" />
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