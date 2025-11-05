@extends('dashboard.admin.index')
@section('content')
<div class="container-fluid">
   <div class="row justify-content-between">
      <div class="col-lg-12 mb-2">
         <div class="row justify-content-between">
            <div class="col-sm-6 col-md-6">
               <div id="user_list_datatable_info" class="dataTables_filter">
                  <form class="mr-3 position-relative" action="{{ route('admin.recherche') }}" method="get" autocomplete="off">
                     <div class="form-group mb-0">
                        <input type="search" class="form-control search typeahead" id="search" name="search" placeholder="Chercher un produit" value="{{request('search')}}" required aria-controls="user-list-table">
                     </div>
                  </form>
               </div>
            </div>
            <div class="col-sm-6 col-md-6">
               <div class="user-list-files d-flex float-right">
                  <a href="{{url('/admin/products/update-all')}}" class="btn btn-sm iq-bg-success">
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
                  <h4 class="card-title">Liste des produits</h4>
               </div>
               <div class="iq-card-header-toolbar d-flex align-items-center">
                  <div class="col-md-6 align-self-center">
                     <div class="dropdown">
                        <span class="dropdown-toggle dropdown-bg" id="dropdownMenuButton2" data-toggle="dropdown"
                           aria-expanded="false"
                           style="background: #e5f2ff !important;color: #0084ff !important;padding: 12px;">Tous les
                           produits
                        </span>
                        <div class="dropdown-menu dropdown-menu-center " aria-labelledby="dropdownMenuButton" style="">
                           <a class="dropdown-item" href="{{url('/admin/products/all/bestseller')}}">Best seller</a>
                           <a class="dropdown-item" href="{{url('/admin/products/all/discount')}}">En promotion</a>
                           <a class="dropdown-item" href="{{url('/admin/products/all/hidden')}}">Invisible</a>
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
                              href="{{ url('/') }}/admin/products/gamme/{{$gamme->id}}">{{$gamme->name}}</a>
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
                           <th scope="col">Sous Marque</th>
                           <th scope="col">Gamme</th>
                           <th scope="col">Type peaux</th>
                           <th scope="col">Type soins</th>
                           <th scope="col">Prix</th>
                           <th scope="col">Prix spéciale</th>
                           <th scope="col">Prix promo</th>
                           <th scope="col">Best seller</th>
                           <th scope="col">Action</th>
                        </tr>
                     </thead>
                     <tbody>
                        @foreach ($products as $product)
                        <tr>
                           <td>{{$loop->index + 1 }}</td>
                           <td>
                              @if($product->image == null)
                              <img src="{{ url('/') }}/soft/images/placeholder.png" alt="evt-img-tag" width="90px" />
                              @else
                              <img src="{{ url('/') }}/{{$product->image}}" alt="{{$product->name}}" style="width:90px">
                              @endif
                           </td>
                           <td>{{$product->name}}</td>
                           <td>
                              @if($product->categorie_id == null)
                              ----
                              @else
                              {{$product->categorie->name}}
                              @endif
                           </td>
                           <td>
                              @if($product->gamme_id == null)
                              ----
                              @else
                              {{$product->gamme->name }}
                              @endif

                           </td>
                           <td>
                              @if($product->skintypes->count() > 0)
                              <ol>
                                 @foreach($product->skintypes as $skin)
                                 <li>{{$skin->name}}</li>
                                 @endforeach
                              </ol>
                              @else
                              ----
                              @endif
                           </td>
                           <td>
                              @if($product->types->count() > 0)
                              <ol>
                                 @foreach($product->types as $mytype)
                                 <li>{{$mytype->name}}</li>
                                 @endforeach
                              </ol>
                              @else
                              ----
                              @endif
                           </td>
                           <td>
                              {{$product->price }}DT
                           </td>
                           <td>{{$product->specialPrice}}DT</td>
                           <td>
                              @if($product->discount == null)
                              ----
                              @else
                              {{$product->discountPrice}}DT
                              @endif
                           </td>
                           <td>
                              @if($product->bestSeller == 1)
                              <div class="badge badge-pill badge-info text-white">oui</div>
                              @else
                              <div class="badge badge-pill badge-danger text-white">non</div>
                              @endif
                           </td>
                           <td>
                              <div class="flex align-items-center list-user-action">
                                 <a data-toggle="tooltip" data-placement="top" title="" data-original-title="Modifier"
                                    href="{{url('/admin/products/'.$product->id.'/edit')}}"><i
                                       class="ri-pencil-line"></i></a>
                                 <a class="iq-bg-info" data-toggle="tooltip" data-placement="top" title=""
                                    data-original-title="Modifier video et image couverture"
                                    href="{{url('/admin/products/video/'.$product->id)}}"><i
                                       class="ri-video-line"></i></a>
                                 <a class="iq-bg-warning" data-toggle="tooltip" data-placement="top" title=""
                                    data-original-title="Bestseller"
                                    href="{{url('/admin/products/'.$product->id.'/best')}}"><i
                                       class="ri-star-line"></i></a>
                                 @if($product->hidden == 1)
                                 <a class="iq-bg-danger" data-toggle="tooltip" data-placement="top" title=""
                                    data-original-title="invisible->visible"
                                    href="{{url('/admin/products/show/'.$product->id)}}"><i
                                       class="ri-eye-off-line"></i></a>
                                 @else
                                 <a class="iq-bg-success" data-toggle="tooltip" data-placement="top" title=""
                                    data-original-title="visible->invisible"
                                    href="{{url('/admin/products/show/'.$product->id)}}"><i class="ri-eye-line"></i></a>
                                 @endif
                                 <a class="iq-bg-success" data-toggle="tooltip" data-placement="top" title="" data-original-title="Modifier metadatas" href="{{url('/admin/products/metadata/'.$product->id)}}" ><i class="ri-slideshow-line"></i></a> 
                              </div>
                           </td>
                        </tr>
                        @endforeach
                     <tbody>
                  </table>
               </div>
               <div class="d-flex justify-content-center">
                  {!! $products->links() !!}
               </div>
            </div>
         </div>
      </div>
   </div>
</div>
@endsection