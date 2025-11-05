@extends('dashboard.admin.index')
@section('content')
            <div class="container-fluid"> 
                <div class="row">
	               <div class="col-lg-12">
                     <div class="iq-card">
                        <div class="iq-card-header d-flex justify-content-between">
                           <div class="iq-header-title">
                              <h4 class="card-title">Liste des Bannières</h4>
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
                                       <th scope="col">Titre</th>
                                       <th scope="col">Description</th>
                                       <th scope="col">image</th>
                                       <th scope="col">Action</th>
                                    </tr>
                                 </thead>
                                 <tbody>
								          @foreach ($sliders as $slider)
                                   <tr>
                                    <td>
                                        {{$loop->index + 1 }}
                                    </td>
                                    
                                    <td>{{$slider->titre}}</td>
                                    <td>
                                        {{ \Illuminate\Support\Str::limit($slider->description, $limit = 20, $end = '...') }}
                                    </td>
                                    <td>
                                       @if($slider->image == null)
                                       <img src="{{ url('/') }}/soft/images/placeholder.png" alt="evt-img-tag" width="200px"/>
                                       @else
                                        <img src="{{ url('/') }}/{{$slider->image}}" alt="{{$slider->name}}" style="width:200px">
                                       @endif                           
                                    </td>
                                    
                                    <td>
                                       <div class="flex align-items-center list-user-action">
                                        @if($slider->link != null)
                                        <a data-toggle="tooltip" data-placement="top" title="" data-original-title="visiter lien" href="{{ $slider->link }}" ><i class="ri-links-line"></i></a>
                                        @endif   
                                        <a data-toggle="tooltip" data-placement="top" title="" data-original-title="Modifier" href="{{url('/admin/banners/'.$slider->id.'/edit')}}" ><i class="ri-pencil-line"></i></a>
                                       </div>
                                    </td>
                                   </tr>
								 @endforeach
                                 <tbody> 
                              </table>
                           </div>
                           <div class="d-flex justify-content-center">
                              {!! $sliders->links() !!}
                           </div>
                        </div>
                     </div>
                  </div>
	            </div>
            </div>
@endsection

				