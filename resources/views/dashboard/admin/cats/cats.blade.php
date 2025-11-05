@extends('dashboard.admin.index')
@section('content')
            <div class="container-fluid"> 
                <div class="row">
	               <div class="col-lg-12">
                     <div class="iq-card">
                        <div class="iq-card-header d-flex justify-content-between">
                           <div class="iq-header-title">
                              <h4 class="card-title">Liste des sous marques</h4>
                           </div>
                           <div class="iq-card-header-toolbar d-flex align-items-center">
                              <span class="table-add float-right mb-3 mr-2">
                              <a href="{{url('/admin/sous-marques/update-all')}}" class="btn btn-sm iq-bg-success"><i class="ri-refresh-line"></i><span class="pl-1">Mettre à jour</span></i>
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
                                       <th scope="col">Description</th>
                                       <th scope="col">Visibilité</th>
                                       <th scope="col">Action</th>
                                    </tr>
                                 </thead>
                                 <tbody>
								           @foreach ($cats as $cat)
                                   <tr>
                                    <td>{{$loop->index + 1 }}</td>
                                    
                                    <td>
                                       @if($cat->image == null)
                                       <img src="{{ url('/') }}/soft/images/placeholder.png" alt="evt-img-tag" width="200px"/>
                                       @else
                                        <img src="{{ url('/') }}/{{$cat->image}}" alt="{{$cat->name}}" style="width:200px">
                                       @endif                           
                                    </td>
                                    <td>{{$cat->name}}</td>
                                    <td>
                                     @if($cat->description == null)
                                     ----
                                     @else
                                    {!! \Illuminate\Support\Str::limit($cat->description, $limit = 100, $end = '...') !!}
                                     @endif 
                                    </td>
                                    <td>
                                       @if($cat->hidden == 1)
                                        <div class="badge badge-pill badge-danger text-white">invisible au niveau du menu</div>
                                      @else
                                      <div class="badge badge-pill badge-info text-white">visible au niveau du menu</div>
                                       @endif
                                   </td>
                                    <td>
                                       <a data-toggle="tooltip" data-placement="top" title="" data-original-title="Modifier" href="{{url('/admin/sous-marques/'.$cat->id.'/edit')}}" ><i class="ri-pencil-line"></i></a>
                                       <a class="iq-bg-success" data-toggle="tooltip" data-placement="top" title="" data-original-title="Modifier metadatas" href="{{url('/admin/sous-marques/metadata/'.$cat->id)}}" ><i class="ri-slideshow-line"></i></a> 
                                       @if($cat->hidden == 1)
                                        <a class="iq-bg-danger" data-toggle="tooltip" data-placement="top" title=""
                                         data-original-title="Passer d'invisible à visible au niveau du menu"
                                         href="{{url('/admin/sous-marques/menu/'.$cat->id)}}"><i
                                          class="ri-eye-off-line"></i></a>
                                         @else
                                        <a class="iq-bg-success" data-toggle="tooltip" data-placement="top" title=""
                                    data-original-title="Passer de visible à invisible au niveau du menu"
                                    href="{{url('/admin/sous-marques/menu/'.$cat->id)}}"><i class="ri-eye-line"></i></a>
                                         @endif
                                    </td>
                                   </tr>
								  @endforeach
                                 <tbody> 
                              </table>
                           </div>
                           <div class="d-flex justify-content-center">
                              {!! $cats->links() !!}
                           </div>
                        </div>
                     </div>
                  </div>
	            </div>
            </div>
@endsection

				