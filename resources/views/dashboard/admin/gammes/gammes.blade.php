@extends('dashboard.admin.index')
@section('content')
            <div class="container-fluid"> 
                <div class="row">
	               <div class="col-lg-12">
                     <div class="iq-card">
                        <div class="iq-card-header d-flex justify-content-between">
                           <div class="iq-header-title">
                              <h4 class="card-title">Liste des gammes</h4>
                           </div>
                           <div class="iq-card-header-toolbar d-flex align-items-center">
						            <span class="table-add float-right mb-3 mr-2">
                              <a href="{{url('/admin/gammes/update-all')}}" class="btn btn-sm iq-bg-success"><i class="ri-refresh-line"></i><span class="pl-1">Mettre à jour</span></i>
                              </a>
                              </span>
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
                           <div class="table-responsive">
						            <table class="table table-striped table-bordered">
                                 <thead>
                                    <tr>
                                       <th scope="col">No.</th>
									             <th scope="col">Image</th>
                                       <th scope="col">Titre</th>
                                       <th scope="col">Sous marque</th>
                                       <th scope="col">NB produit</th>
                                       <th scope="col">Visibilité</th>
                                       <th scope="col">Acceuil</th>
                                       <th scope="col">Action</th>
                                    </tr>
                                 </thead>
                                 <tbody>
								         @foreach ($gammes as $gamme)
                                   <tr>
                                    <td>{{$loop->index + 1 }}</td>
                                    <td> @if($gamme->image == null)
                                       <img src="{{ url('/') }}/soft/images/placeholder.png" alt="evt-img-tag" width="200px"/>
                                       @else
                                       <img src="{{ url('/') }}/{{$gamme->image}}" style="width:200px">
                                       @endif  
                                    </td>
                                    <td>{{$gamme->name}}</td>
                                    <td>
                                      @if($gamme->categorie_id != null)
                                      {{$gamme->categorie->name}}
                                      @else
                                       ----
                                      @endif
                                    </td>
                                    <td>
                                     @if($gamme->products->count() > 0)
                                     <div class="badge badge-pill badge-success text-white">{{$gamme->products->count()}} Produits</div>
                                     @else
                                      <div class="badge badge-pill badge-dark text-white">pas des produits</div>
                                     @endif
                                    </td>
                                    <td>
                                       @if($gamme->hidden == 1)
                                        <div class="badge badge-pill badge-danger text-white">invisible au niveau du menu</div>
                                      @else
                                      <div class="badge badge-pill badge-info text-white">visible au niveau du menu</div>
                                       @endif
                                   </td>
                                  <td>
                                  @if($gamme->show == 0)
                                  non visible dans la page d'acceuil
                                  @else
                                  visible dans la page d'acceuil
                                  @endif
                                  </td>
                                    <td>
                                       <div class="flex align-items-center list-user-action">
                                        <a data-toggle="tooltip" data-placement="top" title="" data-original-title="Modifier" href="{{url('/admin/gammes/'.$gamme->id.'/edit')}}" ><i class="ri-pencil-line"></i></a>
                                        <a class="iq-bg-warning" data-toggle="tooltip" data-placement="top" title="" data-original-title="visibilité au niveau du page d'acceuil" href="{{url('/admin/gammes/'.$gamme->id.'/show')}}" ><i class="ri-star-line"></i></a>
                                        <a class="iq-bg-success" data-toggle="tooltip" data-placement="top" title="" data-original-title="Modifier metadatas" href="{{url('/admin/gammes/metadata/'.$gamme->id)}}" ><i class="ri-slideshow-line"></i></a>
                                        @if($gamme->hidden == 1)
                                        <a class="iq-bg-danger" data-toggle="tooltip" data-placement="top" title=""
                                         data-original-title="Passer d'invisible à visible au niveau du menu"
                                         href="{{url('/admin/gammes/menu/'.$gamme->id)}}"><i
                                          class="ri-eye-off-line"></i></a>
                                         @else
                                        <a class="iq-bg-success" data-toggle="tooltip" data-placement="top" title=""
                                    data-original-title="Passer de visible à invisible au niveau du menu"
                                    href="{{url('/admin/gammes/menu/'.$gamme->id)}}"><i class="ri-eye-line"></i></a>
                                 @endif 
                                       </div>
                                    </td>
                                   </tr>
								           @endforeach
                                 <tbody> 
                              </table>
                           </div>
                           <div class="d-flex justify-content-center">
                         
                           </div>
                        </div>
                     </div>
                  </div>
	            </div>
            </div>
@endsection

				