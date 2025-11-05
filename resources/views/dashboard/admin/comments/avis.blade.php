@extends('dashboard.admin.index')
@section('content')
            <div class="container-fluid"> 
                <div class="row">
	               <div class="col-lg-12">
                     <div class="iq-card">
                        <div class="iq-card-header d-flex justify-content-between">
                           <div class="iq-header-title">
                              <h4 class="card-title">Liste des Commentaires</h4>
                           </div>
                           <div class="iq-card-header-toolbar d-flex align-items-center">
						            <span class="table-add float-right mb-3 mr-2">
                              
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
                                       <th scope="col">Nom et prénom</th>
                                       <th scope="col">Email</th>
                                       <th scope="col">Commentaire</th>
                                       <th scope="col">Visibilité</th>
                                       <th scope="col">Action</th>
                                    </tr>
                                 </thead>
                                 <tbody>
								     @foreach ($comments as $comment)
                                   <tr>
                                    <td>
                                        {{$loop->index + 1 }}
                                    </td>
                                    
                                    <td>{{$comment->name}}</td>
                                    <td>{{$comment->email}}</td>
                                    <td>{{$comment->content}}</td>
                                    <td>
                                       @if($comment->hidden == 1)
                                       <div class="badge badge-pill badge-danger text-white">Non visible</div>
                                       @else
                                       <div class="badge badge-pill badge-success text-white">visible</div>
                                       @endif                           
                                    </td>
                                    
                                    <td>
                                       <div class="flex align-items-center list-user-action">
                                        @if($comment->hidden == 1)
                                        <a data-toggle="tooltip" data-placement="top" title="" data-original-title="visibilité au niveau du page avis" href="{{url('/admin/comments/'.$comment->id.'/show')}}" ><i class="ri-eye-off-line"></i></a>
                                        @else
                                        <a data-toggle="tooltip" data-placement="top" title="" data-original-title="visibilité au niveau du page avis" href="{{url('/admin/comments/'.$comment->id.'/show')}}" ><i class="ri-eye-line"></i></a>
                                        @endif   
                                        <a data-toggle="tooltip" data-placement="top" title="" data-original-title="Supprimer" href="{{url('/admin/comments/delete/'.$comment->id)}}" ><i class="ri-delete-bin-2-line"></i></a>
                                       </div>
                                    </td>
                                   </tr>
								          @endforeach
                                 <tbody> 
                              </table>
                           </div>
                           <div class="d-flex justify-content-center">
                              {!! $comments->links() !!}
                           </div>
                        </div>
                     </div>
                  </div>
	            </div>
            </div>
@endsection