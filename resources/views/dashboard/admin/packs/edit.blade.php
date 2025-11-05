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
                           <h4 class="card-title">Mettre à jour pack</h4>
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
                        <form method="POST" action="{{ url('/admin/packs/'.$pack->id) }}" enctype="multipart/form-data">
                           <input type="hidden" name="_method" value="PUT">
                           {{ csrf_field() }}
                           <div class="row justify-content-center">
                              <div class="form-group col-sm-12 col-lg-12">
                                 <label for="fname">Titre</label>
                                 <input type="text" class="form-control" name="name" id="fname" placeholder="Nom"
                                    value="{{ $pack->name }}" required="required">
                                 <span class="text-danger">@error('name'){{ $message }} @enderror</span>
                              </div>
                              <div class="form-group col-sm-12 col-lg-12">
                                 <label for="fname">Description</label>
                                 <textarea class="form-control" name="description"
                                    id="summernote">{{ $pack->description }}</textarea>
                                 <span class="text-danger">@error('description'){{ $message }} @enderror</span>
                              </div>
                              <div class="form-group col-sm-12 col-lg-12">
                                 <label for="exampleFormControlSelect2">Gamme</label>
                                 <select class="form-control" id="exampleFormControlSelect2" name="gamme_id">
                                    <option value="">selectionner une gamme</option>
                                    @foreach($gammes as $gamme)
                                    <option value="{{$gamme->id}}" {{ $pack->gamme_id == $gamme->id ? 'selected'
                                       :''}}>{{$gamme->name}}</option>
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
                                 @if($pack->image == null)
                                 <img src="{{ url('/') }}/soft/images/placeholder.png" id="evt-img-tag" width="200px" />
                                 @else
                                 <img src="{{url('/')}}/{{$pack->image}}" id="evt-img-tag" width="200px" />
                                 @endif
                              </div>
                             
                           </div>
                           
                           <div class="row justify-content-center">
                              <h4>Liste des produits</h4>
                                 <div class="table-responsive">
                                    <table class="table table-striped table-bordered">
                                       <thead>
                                          <tr>
                                             <th scope="col">No.</th>
                                             <th scope="col">Image</th>
                                             <th scope="col">Titre</th>
                                             <th scope="col">Prix</th>
                                          </tr>
                                       </thead>
                                       <tbody>
                                          @foreach ($pack->products as $product)
                                          <tr>
                                             <td>{{$loop->index + 1 }}</td>
                                             <td>
                                                @if($product->image == null)
                                                <img src="{{ url('/') }}/soft/images/placeholder.png" alt="evt-img-tag"
                                                   width="90px" />
                                                @else
                                                <img src="{{ url('/') }}/{{$product->image}}" alt="{{$product->name}}"
                                                   style="width:90px">
                                                @endif
                                             </td>
                                             <td>{{$product->name}}</td>
                                             <td>
                                                {{$product->price }}DT
                                             </td>
                                          </tr>
                                          @endforeach
                                       <tbody>
                                    </table>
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