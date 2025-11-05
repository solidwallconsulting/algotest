@extends('dashboard.admin.index')
@section('content')
<div class="container-fluid">
   <div class="row justify-content-between">
   <div class="col-lg-12 mb-2">
         <div class="row justify-content-between">
            <div class="col-sm-6 col-md-6">
               <div id="user_list_datatable_info" class="dataTables_filter">
                  <form class="mr-3 position-relative" action="{{ route('admin.recherchepack') }}" method="get" autocomplete="off">
                     <div class="form-group mb-0">
                        <input type="search" class="form-control search typeahead" id="searchPack" name="search" placeholder="Chercher un pack" value="{{request('search')}}" required aria-controls="user-list-table">
                     </div>
                  </form>
               </div>
            </div>
            <div class="col-sm-6 col-md-6">
               <div class="user-list-files d-flex float-right">
                  <a href="{{url('/admin/packs/update-all')}}" class="btn btn-sm iq-bg-success">
                     <i class="ri-refresh-line"></i><span class="pl-1">Mettre à jour</span>
                  </a>
               </div>
            </div>
         </div>
      </div>
      <div class="col-lg-12">
         <div class="iq-card">
            <div class="iq-card-header d-flex justify-content-between">
               <div class="iq-header-title">
                  <h4 class="card-title">Liste Des Packs & Coffrets </h4>
               </div>
               <div class="iq-card-header-toolbar d-flex align-items-center">
                  <div class="col-md-6 align-self-center">
                     <div class="dropdown">
                        <span class="dropdown-toggle dropdown-bg" id="dropdownMenuButton2" data-toggle="dropdown"
                           aria-expanded="false"
                           style="background: #e5f2ff !important;color: #0084ff !important;padding: 12px;">Tous les
                           packs
                        </span>
                        <div class="dropdown-menu dropdown-menu-center " aria-labelledby="dropdownMenuButton" style="">
                          <a class="dropdown-item" href="{{url('/admin/packs/all/visible')}}">Packs visible</a>
                          <a class="dropdown-item" href="{{url('/admin/packs/all/hidden')}}">Packs invisible</a>
                        </div>
                     </div>
                  </div>
                  <div class="col-md-6 align-self-center">
                     <div class="dropdown">
                        <span class="dropdown-toggle dropdown-bg" id="dropdownMenuButton2" data-toggle="dropdown"
                           aria-expanded="false"
                           style="background: #e5f2ff !important;color: #0084ff !important;padding: 12px;">
                           Gammes
                        </span>
                        <div class="dropdown-menu dropdown-menu-center " aria-labelledby="dropdownMenuButton"
                           style="height: 350px;overflow-y: scroll;">
                           @foreach($gammes as $gamme)
                           <a class="dropdown-item"
                              href="{{ url('/') }}/admin/packs/gamme/{{$gamme->id}}">{{$gamme->name}}</a>
                           @endforeach
                        </div>
                     </div>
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
                           <th scope="col">Prix</th>
                           <th scope="col">Prix spéciale</th>
                           <th scope="col">Prix promo</th>
                           <th scope="col">Gamme</th>
                           <th scope="col">Visibilité</th>
                           <th scope="col">Nb produits</th>
                           <th scope="col">Produits</th>
                           <th scope="col">Best seller</th>
                           <th scope="col">Action</th>
                        </tr>
                     </thead>
                     <tbody>
                        @foreach ($packs as $pack)
                        <tr>
                           <td>{{$loop->index + 1 }}</td>
                           <td>
                              @if($pack->image == null)
                              <img src="{{ url('/') }}/soft/images/placeholder.png" alt="evt-img-tag" width="90px" />
                              @else
                              <img src="{{ url('/') }}/{{$pack->image}}" alt="{{$pack->name}}" style="width:90px">
                              @endif
                           </td>
                           <td>{{$pack->name}}</td>
                           <td>
                              {{$pack->price }}DT
                           </td>
                           <td>{{$pack->specialPrice}}DT</td>
                           <td>
                              @if($pack->discount == null)
                              ----
                              @else
                              {{$pack->discountPrice}}DT
                              @endif
                           </td>
                           <td> 
                              @if($pack->gamme_id == null)
                              ----
                              @else
                              {{ $pack->gamme->name }}
                              @endif
                           </td>
                           <td>
                              @if($pack->hidden == 1)
                              <div class="badge badge-pill badge-danger text-white">invisible</div>
                              @else
                              <div class="badge badge-pill badge-info text-white">visible</div>
                              @endif
                           </td>
                           <td>
                              <div class="badge badge-pill badge-primary text-white">{{$pack->products->count()}}</div>
                           </td>
                           <td>
                              <ol>@foreach ($pack->products as $product)
                                 <li><a href="{{url('/admin/products/'.$product->id.'/edit')}}">{{$product->name}}</a>
                                 </li>
                                 @endforeach
                              </ol>
                           </td>
                           <td>
                              @if($pack->bestSeller == 1)
                              <div class="badge badge-pill badge-info text-white">oui</div>
                              @else
                              <div class="badge badge-pill badge-danger text-white">non</div>
                              @endif
                           </td>
                           <td>
                              <div class="flex align-items-center list-user-action">
                                 <a data-toggle="tooltip" data-placement="top" title="" data-original-title="Modifier"
                                    href="{{url('/admin/packs/'.$pack->id.'/edit')}}"><i
                                       class="ri-pencil-line"></i></a>
                                 @if($pack->hidden == 1)
                                 <a class="iq-bg-danger" data-toggle="tooltip" data-placement="top" title=""
                                    data-original-title="invisible->visible"
                                    href="{{url('/admin/packs/show/'.$pack->id)}}"><i
                                       class="ri-eye-off-line"></i></a>
                                 @else
                                 <a class="iq-bg-success" data-toggle="tooltip" data-placement="top" title=""
                                    data-original-title="visible->invisible"
                                    href="{{url('/admin/packs/show/'.$pack->id)}}"><i class="ri-eye-line"></i></a>
                                 @endif
                                 <a class="iq-bg-warning" data-toggle="tooltip" data-placement="top" title=""
                                    data-original-title="Bestseller"
                                    href="{{url('/admin/packs/'.$pack->id.'/best')}}"><i
                                       class="ri-star-line"></i></a>
                                 <a class="iq-bg-info" data-toggle="tooltip" data-placement="top" title=""
                                    data-original-title="Modifier video et image couverture"
                                    href="{{url('/admin/packs/video/'.$pack->id)}}"><i
                                       class="ri-video-line"></i></a>
                                 <a class="iq-bg-success" data-toggle="tooltip" data-placement="top" title="" data-original-title="Modifier metadatas" href="{{url('/admin/packs/metadata/'.$pack->id)}}" ><i class="ri-slideshow-line"></i></a> 
                              </div>
                           </td>
                        </tr>
                        @endforeach
                     <tbody>
                  </table>
               </div>
               <div class="d-flex justify-content-center">
                  {!! $packs->links() !!}
               </div>
            </div>
         </div>
      </div>
   </div>
</div>
@endsection