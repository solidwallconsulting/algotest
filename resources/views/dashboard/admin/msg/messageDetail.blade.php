@extends('admin.index')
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
                                       <h4 class="card-title">Détail message</h4>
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
                                    <form >
                                            <div class="row justify-content-center">
                                                <div class="form-group col-sm-12 col-lg-12">
                                                    <label for="fname">Nom et prénom</label>
                                                     <input type="text" class="form-control" name="name" id="fname" placeholder="Nom" value="{{ $contact->fullname }}" readonly>
											        <span class="text-danger">@error('name'){{ $message }} @enderror</span>
                                                </div>
                                                <div class="form-group col-sm-6 col-lg-6">
                                                    <label for="fname">Email</label>
                                                     <input type="text" class="form-control" name="name" id="fname" placeholder="Nom" value="{{ $contact->email }}" readonly>
											        <span class="text-danger">@error('name'){{ $message }} @enderror</span>
                                                </div>
                                                <div class="form-group col-sm-6 col-lg-6">
                                                    <label for="fname">Adresse</label>
                                                     <input type="text" class="form-control" name="name" id="fname" placeholder="Nom" value="{{ $contact->adresse }}" readonly>
											        <span class="text-danger">@error('name'){{ $message }} @enderror</span>
                                                </div>
                                                <div class="form-group col-sm-6 col-lg-6">
                                                    <label for="fname">Télèphone</label>
                                                     <input type="text" class="form-control" name="name" id="fname" placeholder="Nom" value="{{ $contact->phone }}" readonly>
											        <span class="text-danger">@error('name'){{ $message }} @enderror</span>
                                                </div>
                                                <div class="form-group col-sm-6 col-lg-6">
                                                    <label for="fname">Fax</label>
                                                     <input type="text" class="form-control" name="name" id="fname" placeholder="Nom" value="{{ $contact->fax }}" readonly>
											        <span class="text-danger">@error('name'){{ $message }} @enderror</span>
                                                </div>
                                                <div class="form-group col-sm-12 col-lg-12">
                                                   <label for="fname">Message</label>
                                                   <textarea class="form-control" name="description" readonly>{{ $contact->message }}</textarea>
											       <span class="text-danger">@error('description'){{ $message }} @enderror</span>
                                                </div>
                                               
                                            </div>
									        <div class="row justify-content-center">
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
