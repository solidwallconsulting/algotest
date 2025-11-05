@extends('dashboard.admin.index')

@section('content')
<div class="container-fluid">
               <div class="row">
                  <div class="col-lg-12">
                     <div class="iq-edit-list-data">
                        <div class="tab-content">
                        <div class="tab-pane fade active show" id="personal-information" role="tabpanel">
                               <div class="iq-card">
                                 <div class="iq-card-header d-flex justify-content-between">
                                    <div class="iq-header-title">
                                       <h4 class="card-title">Informations Personnels</h4>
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
                                    <form method="POST" action="{{ url('/admin/profile/edit') }}">
                                    <input type="hidden" name="_method" value="PUT">
                                    {{ csrf_field() }}
                                       <div class="form-group row align-items-center">
                                          <div class="col-md-12">
                                             <div class="profile-img-edit">
                                                <img class="profile-pic" src="{{asset('/soft/images/user/11.png')}}" alt="profile-pic">
                                             </div>
                                          </div>
                                       </div>
                                       <div class=" row align-items-center">
                                          <div class="form-group col-sm-6">
                                             <label for="fname">Nom & Prenom:</label>
                                             <input type="text" class="form-control" name="name" value = "{{ Auth::guard('admin')->user()->name }}" required>
                                          </div>
                                          <div class="form-group col-sm-6">
                                             <label for="lname">Email:</label>
                                             <input type="text" class="form-control" name="email" value="{{ Auth::guard('admin')->user()->email }}" required>
                                          </div>
                                          <div class="form-group col-sm-6">
                                             <label for="dob">Télèphone:</label>
                                             <input type="text" class="form-control" name="phone"  value="{{ Auth::guard('admin')->user()->phone }}" required>
                                          </div>
                                       </div>
                                       <div class="row justify-content-center">
                                       <button type="submit" class="btn btn-primary mr-2">Enregistrer</button>
                                       <button type="reset" class="btn iq-bg-danger">Cancle</button>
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