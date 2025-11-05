@extends('dashboard.admin.index')
@section('content')
<div class="container-fluid">
               <div class="row justify-content-center">
                  <div class="col-lg-12">
                     <div class="iq-edit-list-data">
                        <div class="tab-content">
                           <div class="tab-pane fade active show" id="personal-information" role="tabpanel">
                               <div class="iq-card">
                                 <div class="iq-card-header d-flex justify-content-center">
                                    <div class="iq-header-title">
                                       <h4 class="card-title">Mettre à jour informatio du site
                                       </h4>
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
                                    <form method="POST" action="{{ url('/admin/info') }}" enctype="multipart/form-data">
                                       <input type="hidden" name="_method" value="PUT">
							                     {{ csrf_field() }}
                                            <div class="row justify-content-center">
                                                <div class="form-group col-sm-6 col-lg-6">
                                                   <label for="dob" style="color:red;">Titre du prix spécial:</label>
                                                   <input type="text" class="form-control" name="name_specialprice"  value="{{ $info->name_specialprice }}" required> 
											                  <span class="text-danger">@error('name_specialprice'){{ $message }} @enderror</span>
                                                </div>
                                                <div class="form-group col-sm-6 col-lg-6">
                                                   <label for="dob" style="color:red;">Pourcentage de réduction de prix spécial:</label>
                                                   <input type="number" class="form-control" name="percentage_vip"  value="{{ $info->percentage_vip }}" required> 
											                  <span class="text-danger">@error('percentage_vip'){{ $message }} @enderror</span>
                                                </div>
                                                <div class="form-group col-sm-6 col-lg-6">
                                                    <label for="fname">Email</label>
                                                     <input type="text" class="form-control" name="email" placeholder="titre" value="{{ $info->email }}" required>
											                    <span class="text-danger">@error('email'){{ $message }} @enderror</span>
                                                </div>
                                                <div class="form-group col-sm-6 col-lg-6">
                                                   <label for="dob">Télèphone:</label>
                                                   <input type="text" class="form-control" name="phone"  value="{{ $info->phone }}" required>
											                    <span class="text-danger">@error('phone'){{ $message }} @enderror</span>
                                                </div>
                                                <div class="form-group col-sm-4 col-lg-4">
                                                   <label for="dob">Frais livraison:</label>
                                                   <input type="text" class="form-control" name="livraison"  value="{{ $info->livraison }}" required>
											                    <span class="text-danger">@error('livraison'){{ $message }} @enderror</span>
                                                </div>
                                                <div class="form-group col-sm-4 col-lg-4">
                                                   <label for="dob">Facebook:</label>
                                                   <input type="text" class="form-control" name="facebook"  value="{{ $info->facebook }}" required>
											                    <span class="text-danger">@error('facebook'){{ $message }} @enderror</span>
                                                </div>
                                                <div class="form-group col-sm-4 col-lg-4">
                                                   <label for="dob">Instagrame:</label>
                                                   <input type="text" class="form-control" name="instagram"  value="{{ $info->instagram }}" required>
											                    <span class="text-danger">@error('instagram'){{ $message }} @enderror</span>
                                                </div>
                                               
                                                <div class="form-group col-sm-12 col-lg-12">
                                                   <label for="dob">Description:</label>
                                                   <textarea class="form-control" name="description" required>{{ $info->description }}</textarea> 
											                    <span class="text-danger">@error('description'){{ $message }} @enderror</span>
                                                </div>
                                               
                                                
                                            </div>
									                 <div class="row justify-content-center">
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
