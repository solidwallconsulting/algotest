@extends('admin.index')
@section('content')
            <div class="container-fluid"> 
                <div class="row">
	               <div class="col-lg-12">
                     <div class="iq-card">
                        <div class="iq-card-header d-flex justify-content-between">
                           <div class="iq-header-title">
                              <h4 class="card-title">Liste des messages de contact</h4>
                           </div>
                           <div class="iq-card-header-toolbar d-flex align-items-center">
						            <span class="table-add float-right mb-3 mr-2">
                               <a href="{{url('/admin/reclamations')}}" class="btn btn-sm iq-bg-success"><i class="ri-arrow-right-line"></i><span class="pl-1">Réclamations</span></i>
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
                                       <th scope="col">Nom & Prénom</th>
                                       <th scope="col">Email</th>
                                       <th scope="col">Téléphone</th>
                                       <th scope="col">Fax</th>
                                       <th scope="col">Adresse</th>
                                       <th scope="col">Message</th>
                                       <th scope="col">status</th>
                                       <th scope="col">Action</th>
                                    </tr>
                                 </thead>
                                 <tbody>
                                 @foreach ($contacts as $contact)
                                 <tr>
                                    <td>{{$contact->fullname}}</td>
                                    <td>{{$contact->email}}</td>
                                    <td>{{$contact->phone}}</td>
                                    @if($contact->fax != null)
                                    <td>{{$contact->fax}}</td>
                                    @else
                                    <td>---</td>
                                    @endif
                                    <td>{{$contact->adresse}}</td>
                                    <td>
                                     @if($contact->status == 2)
                                     <div class="badge badge-pill badge-success text-white">Examiné</div>
                                     @else
                                      <div class="badge badge-pill badge-warning text-white">Non Examiné</div>
                                     @endif
                                    </td>
                                    <td>{{\Illuminate\Support\Str::limit($contact->message, 20)}}...</td>
                                    <td>
                                       <div class="flex align-items-center list-user-action">
                                        <a data-toggle="tooltip" data-placement="top" title="" data-original-title="voir détails" href="{{url('/admin/contacts/'.$contact->id.'/edit')}}" ><i class="ri-eye-line"></i></a>
                                        <a data-toggle="tooltip" data-placement="top" title="" data-original-title="Supprimer" href="{{url('/admin/contacts/delete/'.$contact->id)}}"><i class="ri-delete-bin-line"></i></a>
                                        <a data-toggle="tooltip" data-placement="top" title="" data-original-title="examiné/non examiné" href="{{url('/admin/contacts/activate/'.$contact->id)}}"><i class="ri-checkbox-line"></i></a>
                                        <a data-toggle="tooltip" data-placement="top" title="" data-original-title="envoyer email" href="mailto:{{$contact->email}}"><i class="ri-mail-send-line"></i></a>
                                       </div>
                                    </td>
                                  </tr>
									 @endforeach
                                 <tbody> 
                              </table>
                           </div>
                           <div class="d-flex justify-content-center">
                              {!! $contacts->links() !!}
                           </div>
                        </div>
                     </div>
                  </div>
	            </div>
            </div>
@endsection

				