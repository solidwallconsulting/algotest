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
                  <a href="{{url('/admin/types')}}" class="btn btn-sm iq-bg-info">
                     <i class="ri-add-line"></i><span class="pl-1">Types de soin</span>
                  </a>
                </div>
            </div>
         </div>
      </div>
      <div class="col-lg-12">
         <div class="iq-card">
            <div class="iq-card-header d-flex justify-content-between">
               <div class="iq-header-title">
                  <h4 class="card-title">Liste des soins</h4>
               </div>
               <div class="iq-card-header-toolbar d-flex align-items-center">
                 <div class="user-list-files d-flex float-right">
                  <a href="{{url('/admin/soins/create')}}" class="btn btn-sm iq-bg-success">
                     <i class="ri-add-line"></i><span class="pl-1">Nouveau soin</span>
                  </a>
                 </div>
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
                           <th scope="col">Type soin</th>
                           <th scope="col">Ordre</th>
                           <th scope="col">NB produits</th>
                           <th scope="col">Produits</th>
                           <th scope="col">Action</th>
                        </tr>
                     </thead>
                     <tbody>
                        @foreach ($mysoins as $mysoin)
                        <tr>
                           <td>{{$loop->index + 1 }}</td>

                           <td>
                              @if($mysoin->image == null)
                              <img src="{{ url('/') }}/soft/images/placeholder.png" alt="evt-img-tag" width="100px" />
                              @else
                              <img src="{{ url('/') }}/{{$mysoin->image}}" alt="{{$mysoin->name}}" style="width:100px">
                              @endif
                           </td>
                           <td>{{$mysoin->name}}</td>
                           <td>{{$mysoin->soin->name}}</td>
                           <td>{{$mysoin->trie}}</td>
                           <td>
                              @if($mysoin->isProduct == 0)
                              <div class="badge badge-pill badge-primary text-white">{{$mysoin->products->count()}}</div>
                              @else
                              <div class="badge badge-pill badge-primary text-white">{{$packs->count()}}</div>
                              @endif
                           </td>
                           <td>
                              @if($mysoin->isProduct == 0)
                              <ol>
                                 @foreach ($mysoin->products as $product)
                                 <li><a href="{{url('/admin/products/'.$product->id.'/edit')}}">{{$product->name}}</a>
                                 </li>
                                 @endforeach
                              </ol>
                              @else
                              <ol>@foreach ($packs as $pack)
                                 <li>
                                    {{$pack->name}}
                                 </li>
                                 @endforeach
                              </ol>
                              @endif
                           </td>
                           <td>
                              <div class="flex align-items-center list-user-action">
                                 <a data-toggle="tooltip" data-placement="top" title="" data-original-title="Modifier"
                                    href="{{url('/admin/soins/'.$mysoin->id.'/edit')}}"><i class="ri-pencil-line"></i></a>
                                 <a class="iq-bg-danger show_confirm" data-toggle="tooltip" data-placement="top" title=""
                                    data-original-title="supprimer" href="{{url('/admin/soins/delete/'.$mysoin->id)}}"><i
                                       class="ri-delete-bin-line"></i></a>
                                 <a class="iq-bg-success" data-toggle="tooltip" data-placement="top" title="" data-original-title="Modifier metadatas" href="{{url('/admin/soins/metadata/'.$mysoin->id)}}" ><i class="ri-slideshow-line"></i></a>      
                              </div>
                           </td>

                        </tr>
                        @endforeach
                     <tbody>
                  </table>
               </div>
               <div class="d-flex justify-content-center">
                  {!! $mysoins->links() !!}
               </div>
            </div>
         </div>
      </div>
   </div>
</div>
@endsection