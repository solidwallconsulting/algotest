@extends('dashboard.admin.index')
@section('content')
<div class="container-fluid">
   <div class="row justify-content-between">
      <div class="col-lg-12 mb-2">
         <div class="row justify-content-between">
            <div class="col-sm-6 col-md-6">
            </div>
            <div class="col-sm-6 col-md-6">
               <div class="user-list-files d-flex float-right">
                  <a href="{{url('/admin/type-peaux/create')}}" class="btn btn-sm iq-bg-success">
                     <i class="ri-add-line"></i><span class="pl-1">Nouveau  type de peau</span>
                  </a>
               </div>
            </div>
         </div>
      </div>
      <div class="col-lg-12">
         <div class="iq-card">
            <div class="iq-card-header d-flex justify-content-between">
               <div class="iq-header-title">
                  <h4 class="card-title">Liste des types des peaux</h4>
               </div>
               <div class="iq-card-header-toolbar d-flex align-items-center">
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
                           <th scope="col">Nb Produits</th>
                           <th scope="col">Produits</th>
                           <th scope="col">Action</th>
                        </tr>
                     </thead>
                     <tbody>
                        @foreach ($skins as $skin)
                        <tr>
                           <td>{{$loop->index + 1 }}</td>

                           <td>
                              @if($skin->image == null)
                              <img src="{{ url('/') }}/soft/images/placeholder.png" alt="evt-img-tag" width="200px" />
                              @else
                              <img src="{{ url('/') }}/{{$skin->image}}" alt="{{$skin->name}}" style="width:200px">
                              @endif
                           </td>
                           <td>{{$skin->name}}</td>
                           <td>
                              @if($skin->description == null)
                              ----
                              @else
                              {!! \Illuminate\Support\Str::limit($skin->description, $limit = 100, $end = '...') !!}
                              @endif
                           </td>
                           <td>
                              <div class="badge badge-pill badge-primary text-white">{{$skin->products->count()}}</div>
                           </td>
                           <td>
                              <ol>@foreach ($skin->products as $product)
                                 <li><a href="{{url('/admin/products/'.$product->id.'/edit')}}">{{$product->name}}</a>
                                 </li>
                                 @endforeach
                              </ol>
                           </td>
                           <td>
                              <div class="flex align-items-center list-user-action">
                                 <a data-toggle="tooltip" data-placement="top" title="" data-original-title="Modifier"
                                    href="{{url('/admin/type-peaux/'.$skin->id.'/edit')}}"><i
                                       class="ri-pencil-line"></i></a>
                                 <a class="iq-bg-danger show_confirm" data-toggle="tooltip" data-placement="top"
                                    title="" data-original-title="supprimer"
                                    href="{{url('/admin/type-peaux/delete/'.$skin->id)}}"><i
                                       class="ri-delete-bin-line"></i></a>
                                 <a class="iq-bg-success" data-toggle="tooltip" data-placement="top" title="" data-original-title="Modifier metadatas" href="{{url('/admin/type-peaux/metadata/'.$skin->id)}}" ><i class="ri-slideshow-line"></i></a>      
                              </div>
                           </td>
                        </tr>
                        @endforeach
                     <tbody>
                  </table>
               </div>
               <div class="d-flex justify-content-center">
                  {!! $skins->links() !!}
               </div>
            </div>
         </div>
      </div>
   </div>
</div>
@endsection