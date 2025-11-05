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
                           <h4 class="card-title">Mettre à jour produit</h4>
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
                        <form method="POST" action="{{ url('/admin/products/'.$product->id) }}"
                           enctype="multipart/form-data">
                           <input type="hidden" name="_method" value="PUT">
                           {{ csrf_field() }}
                           <div class="row justify-content-center">
                              <div class="form-group col-sm-12 col-lg-12">
                                 <label for="fname">Titre</label>
                                 <input type="text" class="form-control" name="name" id="fname" placeholder="Nom"
                                    value="{{ $product->name }}" required="required">
                                 <span class="text-danger">@error('name'){{ $message }} @enderror</span>
                              </div>
                              <div class="form-group col-sm-12 col-lg-12">
                                 <label for="fname">Fonction</label>
                                 <input type="text" class="form-control" name="function" id="fname"
                                    placeholder="Fonction" value="{{ $product->function }}">
                                 <span class="text-danger">@error('function'){{ $message }} @enderror</span>
                              </div>
                              <div class="form-group col-sm-12 col-lg-12">
                                 <label for="fname">Description</label>
                                 <textarea class="form-control" name="description"
                                    id="summernote">{{ $product->description }}</textarea>
                                 <span class="text-danger">@error('description'){{ $message }} @enderror</span>
                              </div>
                              <div class="form-group col-sm-12 col-lg-12">
                                 <label for="exampleFormControlSelect2">Sous marque</label>
                                 <select class="form-control" id="exampleFormControlSelect2" name="categorie_id">
                                    <option value="">selectionner sous marque</option>
                                    @foreach($categories as $categorie)
                                    <option value="{{$categorie->id}}" {{$product->categorie_id = $categorie->id ?
                                       'selected' : ''}}>{{$categorie->name}}</option>
                                    @endforeach
                                 </select>
                              </div>
                              <div class="form-group col-sm-12 col-lg-12">
                                 <label for="exampleFormControlSelect2">Gamme</label>
                                 <select class="form-control" id="exampleFormControlSelect2" name="gamme_id">
                                    <option value="">selectionner une gamme</option>
                                    @foreach($gammes as $gamme)
                                    <option value="{{$gamme->id}}" {{ $product->gamme_id == $gamme->id ? 'selected'
                                       :''}}>{{$gamme->name}}</option>
                                    @endforeach
                                 </select>
                              </div>
                              <div class="form-group col-sm-12 col-lg-12">
                                 <label for="exampleFormControlSelect2">Type soins</label>
                                 <select class="form-control js-example-basic-multiple" id="exampleFormControlSelect2" name="typeId[]" multiple="multiple">
                                    @foreach($mytypes as $type)
                                    <option value="{{$type->id}}" {{$type->selected =='yes' ? 'selected' :''}}>{{$type->name}}</option>
                                    @endforeach
                                 </select>
                              </div>
                              <div class="form-group col-sm-12 col-lg-12">
                                 <label for="exampleFormControlSelect2">Type peaux</label>
                                 <select class="form-control select2-multiple" name="skintypesId[]"  multiple="multiple">
                                    @foreach($myskintypes as $skintype)
                                    <option value="{{$skintype->id}}" {{$skintype->selected =='yes' ? 'selected' :''}}>{{$skintype->name}}</option>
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
                                 @if($product->image == null)
                                 <img src="{{ url('/') }}/soft/images/placeholder.png" id="evt-img-tag" width="200px" />
                                 @else
                                 <img src="{{url('/')}}/{{$product->image}}" id="evt-img-tag"
                                    width="200px" />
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

@endsection