@extends('dashboard.admin.index')
@section('content')
            <div class="container-fluid"> 
                <div class="row">
	               <div class="col-lg-12">
                     <div class="iq-card">
                        <div class="iq-card-header d-flex justify-content-between">
                           <div class="iq-header-title">
                              <h4 class="card-title">Liste des bandes publicitaire</h4>
                           </div>
                           <div class="iq-card-header-toolbar d-flex align-items-center">
						            <span class="table-add float-right mb-3 mr-2">
                              <a href="{{url('/admin/pubs/create')}}" class="btn btn-sm iq-bg-success"><i
                                 class="ri-add-fill"><span class="pl-1">Nouvel bande</span></i>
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
						            <table class="table mb-0 table-borderless">
                                 <thead>
                                    <tr>
                                       <th scope="col">No.</th>
                                       <th scope="col">Description</th>
                                       <th scope="col">Lien</th>
                                       <th scope="col">Action</th>
                                    </tr>
                                 </thead>
                                 <tbody>
								           @foreach ($pubs as $pub)
                                   <tr>
                                    <td>{{$loop->index + 1 }}</td>
                                    <td>{!! \Illuminate\Support\Str::limit(strip_tags($pub->content), $limit = 100, $end = '...') !!}
                                    </td>
                                    <td>
                                       @if($pub->link != NULL)
                                       <div class="badge badge-pill badge-info text-white"><a href="{{$pub->link}}">visitez le lien</a><i class="ri-arrow-right-line"></i></div>
                                       @else
                                       <div class="badge badge-pill badge-danger text-white">pas de lien hypertexte</div>
                                       @endif
                                    </td>
                                    <td>
                                       <div class="flex align-items-center list-user-action">
                                        <a data-toggle="tooltip" data-placement="top" title="" data-original-title="Modifier" href="{{url('/admin/pubs/'.$pub->id.'/edit')}}" ><i class="ri-pencil-line"></i></a>
                                        <a class="iq-bg-danger show_confirm" data-toggle="tooltip" data-placement="top" title="" data-original-title="Supprimer" href="{{url('/admin/pubs/delete/'.$pub->id)}}"><i class="ri-delete-bin-line"></i></a>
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

				