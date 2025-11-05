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
                                       <h4 class="card-title">Nouveau commentaire</h4>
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
								            <form method="POST" action="{{ url('/admin/comments/create') }}" enctype="multipart/form-data">
							                  {{ csrf_field() }}
                                            <div class="row justify-content-center">
                                                <div class="form-group col-sm-12 col-lg-12">
                                                    <label for="fname">Nom et prénom</label>
                                                     <input type="text" class="form-control" name="name" id="fname" placeholder="Nom" required = "required">
											         <span class="text-danger">@error('name'){{ $message }} @enderror</span>
                                                </div>
                                                <div class="form-group col-sm-12 col-lg-12">
                                                    <label for="fname">Email</label>
                                                     <input type="email" class="form-control" name="email" id="fname" placeholder="Email" required = "required">
											         <span class="text-danger">@error('email'){{ $message }} @enderror</span>
                                                </div>
                                                <div class="form-group col-sm-12 col-lg-12">
                                                   <label for="fname">Contenu</label>
                                                   <textarea class="form-control" name="content"></textarea>
											     <span class="text-danger">@error('content'){{ $message }} @enderror</span>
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