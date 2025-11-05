<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Str;
use Illuminate\Support\Collection;
use Illuminate\Support\Carbon;
use App\Models\Categorie;
use App\Models\Blog;
use App\Models\Slider;
use App\Models\Banner;
use App\Models\Setting;
use App\Models\Type;
use App\Models\Gamme;
use App\Models\Skintype;
use App\Models\Product;
use Hash;
use Validator;
use Auth;
class ProductController extends Controller
{
    function home(){
        $products=Product::all();
        $blogs=Blog::all();
        return view('dashboard.admin.dash')->with(['produits'=>$products,'blogs'=>$blogs]);
 
     }
   function profile(Request $request){
         $user=Auth::guard('admin')->user();
         $user->update($request->all());
         return redirect()->back()->with('success','vos information est mis à jour avec succès');
    }
  
  function searchProduct(Request $request){
    if($request->search != null)
    { $products=Product::where('name','LIKE', '%'.$request->search.'%')->where('hidden',0)->orderBy('id', 'DESC')->get();
      return view('site.search.search', ['products' => $products,'search' => $request->search]);
    }
    else {
      return view('site.search.search');
    }
  }
  
  function search(Request $request){
    return view('site.search.search');
  }
    
  function best($id){
      $product=Product::where('id',$id)->first();
      if( $product->bestSeller == false)
      {$product->bestSeller=true;}
      else
      { $product->bestSeller=false;}
      $product->save();
      return redirect()->back()->with('success','information du produit est mis à jour avec succès');
  }
    function index(Request $request){
      if($request->search != null){ 
          $products=Product::where('name','like', '%'.$request->search.'%')->orderBy('gamme_id', 'desc')->paginate(10);
      }    
      else{ 
          $products=Product::orderBy('gamme_id', 'desc')->paginate(10);
      }  
      $gammes = Gamme::all();
      return view('dashboard.admin.products.index')->with(['products'=>$products,'gammes'=>$gammes]);
    }
    function updateSoinProducts(){
      $products= Product::all();
      foreach($products as $product){
        if($product->type_id != null)
        {$product->types()->sync($product->type_id);}
      }
      return redirect('/admin/products')->with('success','Les produits est mis à jour avec succès');
    }
    public function updateProducts()
{
    $setting = Setting::findOrFail(1);
    $response = $this->createProductApi();

    if (! $response->successful()) {
        return redirect('/admin/products')
            ->with('error', "Échec de récupération des produits ({$response->status()})");
    }

    // Récupère directement un array
    $cargos = $response->json();
    //dd($cargos);
    if (! is_array($cargos)) {
        return redirect('/admin/products')
            ->with('error', 'Format inattendu de la réponse API');
    }

    foreach ($cargos as $cargo) {
        // 1) findOrNew par uuid
        $prod = Product::firstOrNew(['uuid' => $cargo['_id'] ?? null]);

        // 2) Champs de base
        $name = $cargo['name'] ?? $prod->name;
        $prod->name       = str_replace('/', '-', $name);
        $prod->meta_title = $prod->name;
        $prod->model = str_replace([' ', '&', '%'], ['-', 'et', 'percent'], $prod->name);
        $prod->price      = $cargo['price'] ?? $prod->price;
        $prod->specialPrice = round($prod->price * (1 - $setting->percentage_vip/100), 2);

        // 3) skinTypes, usageTips, ingredients
        if (! empty($cargo['skinTypes'])) {
            $prod->skinTypes = collect($cargo['skinTypes'])
                ->map(fn($t) => "<li>{$t}</li>")
                ->implode('');
        }
        $prod->usageTips   = $cargo['usageTips']   ?? $prod->usageTips;
        if (! empty($cargo['ingredients'])) {
            $prod->ingredients = collect($cargo['ingredients'])
                ->map(fn($i) => "<li>{$i}</li>")
                ->implode('');
        }

        // 4) description
        if (array_key_exists('description', $cargo)) {
            $prod->description      = $cargo['description'];
            $prod->meta_description = $cargo['description'];
        }

        // 5) version interne
        $prod->__v = $cargo['__v'] ?? $prod->__v;

        // 6) Catégorie & niveaux de réduction
        $catData = $cargo['category'] ?? null;
        if (is_array($catData)) {
            $applyLevel = filter_var($catData['applyLevelDiscount'] ?? false, FILTER_VALIDATE_BOOLEAN);
            if ($applyLevel == true) {
                $prod->bestPrice = round($prod->price * 0.7, 2);
                $prod->vipPrice  = round($prod->price * 0.6, 2);
            }
            else{
                $prod->bestPrice = null;
                $prod->vipPrice  = null;
            }
            // Récupérer la gamme
            $gam = Gamme::where('uuid', $catData['_id'] ?? '')->first();
            if ($gam) {
                $prod->gamme_id     = $gam->id;
                $prod->categorie_id = $gam->categorie_id;
                
            }else{
                $prod->gamme_id     = null;
                $prod->categorie_id = null;
                
            }
        } else {
            // par défaut
            $prod->bestPrice = round($prod->price * 0.7, 2);
            $prod->vipPrice  = round($prod->price * 0.6, 2);
        }

        // 7) Discount temporaire
        if (! empty($cargo['discount']) && filter_var($cargo['discount']['discountEnabled'] ?? false, FILTER_VALIDATE_BOOLEAN)) {
            $start = Carbon::parse($cargo['discount']['discountStartDate']);
            $end   = Carbon::parse($cargo['discount']['discountEndDate']);
            if (now()->between($start, $end)) {
                $d = $cargo['discount']['discount'];
                $prod->discount       = $d;
                $prod->discountPrice  = round($prod->price * (1 - $d/100), 2);
                $prod->discountStartDate = $cargo['discount']['discountStartDate'];
                $prod->discountEndDate   = $cargo['discount']['discountEndDate'];
                $prod->discountEnabled = 1;
                $prod->specialPriceDiscount = round($prod->specialPrice * (1 - $d/100), 2);
                // réduc niveau si applicable
                if (! empty($catData['applyLevelDiscount'])) {
                    $prod->vipPriceDiscount  = round($prod->vipPrice * (1 - $d/100), 2);
                    $prod->bestPriceDiscount = round($prod->bestPrice * (1 - $d/100), 2);
                } else {
                    $prod->vipPriceDiscount  = null;
                    $prod->bestPriceDiscount = null;
                }
            }
        }
        else{
                $prod->discount       = null;
                $prod->discountPrice  = null;
                $prod->discountStartDate = null;
                $prod->discountEndDate   = null;
                $prod->discountEnabled = 0;
                $prod->specialPriceDiscount = null;
        }

        // 8) Fonction si <=255
        if (! empty($cargo['function']) && Str::length($cargo['function']) <= 255) {
            $prod->function = $cargo['function'];
        }

        //$prod->hidden = 0;
        $prod->save();
    }

    return redirect('/admin/products')
        ->with('success', 'Les produits ont été mis à jour avec succès.');
}
    function editBlade($id){
        $product=Product::where('id',$id)->first();
        $skintypes = Skintype::all();
        $gammes = Gamme::all();
        $categories = Categorie::all();
        $types =Type::all();
        $mysoins = $product->types()->get();
        $skins = $product->skintypes()->get();
        foreach($skintypes as $skintype)
        {  
        $skintype->selected= "no";
        foreach($skins as $skin){
          if($skintype->id == $skin->id)
            {
              $skintype->selected= "yes";
            }
          }
        }
        foreach($types as $type)
        {  
        $type->selected= "no";
        foreach($mysoins as $mysoin){
          if($type->id == $mysoin->id)
            {
              $type->selected= "yes";
            }
          }
        }
        return view('dashboard.admin.products.productEdit', ['product' => $product,'categories' => $categories,'gammes' => $gammes,'mytypes' => $types,'myskintypes' => $skintypes]);
    }
    function update($id,Request $request){
        try {
            $product=Product::findOrFail($id);
        } 
        catch (ModelNotFoundException $e) {
            return redirect()->back()->with('danger','produit non trouvé');
        }
        try {
            if ($request->file('image') != null) {
              $name = date('YmdHis') . "." .$request->file('image')->getClientOriginalExtension();
              $path = $request->file('image')->move('images',$name);
              $product->image=$path;
            }
            
          } catch (\Throwable $th) {
         return redirect()->back()->with('danger','Erreur lors de la creation');
        }
        $product->name=$request->name;
        $product->description=$request->description;
        $product->categorie_id=$request->categorie_id;
        $product->gamme_id=$request->gamme_id;
        $product->save();
        $product->skintypes()->sync($request->skintypesId); 
        $product->types()->sync($request->typeId);
        return redirect('admin/products')->with('success',$product->name.' '.'est modifiée avec succès');
    }
    public function createProductApi() {
      $theUrl = config('app.guzzle_test_url').'/products';
      $response= Http::withHeaders([
          'session' => 'algovita',
          ])->get($theUrl);
      return $response;
    } 
    function showHide($id){
        $product=Product::where('id', $id)->first();
        if($product->hidden == 1)
        { $product->hidden = 0;}
        else
        {$product->hidden = 1;}
        $product->save();
        return redirect('admin/products')->with('success', "La visibilité du produit ".$product->name." est changer avec succès." );  
    }
    function listeBestseller(){
      $products=Product::where('bestSeller',1)->orderBy('gamme_id', 'desc')->paginate(10);
      $data="best seller";
      $gammes = Gamme::all();
      return view('dashboard.admin.products.productFilter')->with(['products'=>$products,'data'=>$data,'gammes'=>$gammes]);
    }
    function listDiscount(){
      $products=Product::whereNotNull('discount')->orderBy('gamme_id', 'desc')->paginate(10);
      $data="Produit en promotions";
      $gammes = Gamme::all();
      return view('dashboard.admin.products.productFilter')->with(['products'=>$products,'data'=>$data,'gammes'=>$gammes]);
    }
    function listHidden(){
      $products=Product::where('hidden',1)->where('id','!=', 27)->orderBy('gamme_id', 'desc')->paginate(10);
      $data="Produits invisible";
      $gammes = Gamme::all();
      return view('dashboard.admin.products.productFilter')->with(['products'=>$products,'data'=>$data,'gammes'=>$gammes]);
    }
    function listByGamme($id){
      $products=Product::where('gamme_id',$id)->orderBy('id', 'desc')->paginate(10);
      $gammes = Gamme::all();
      $gamme= Gamme::where('id', $id)->first();
      $data="Tous les produits";
      return view('dashboard.admin.products.productFilter')->with(['products'=>$products,'data'=>$data,'gammes'=>$gammes]);
    }
    function editVideoBlade($id){
      $product=Product::where('id',$id)->first();
      return view('dashboard.admin.products.productVideo', ['product' => $product]);
    }
    function updateVideo($id,Request $request){
      try {
          $product=Product::findOrFail($id);
          if($request->hasFile('video')){ 
            if($request->file('image') == null){ 
              return redirect()->back()->with('danger',"l'image de couverture est requise");
            }
          }
      } 
      catch (ModelNotFoundException $e) {
          return redirect()->back()->with('danger','produit non trouvé');
      }
      try {
          if ($request->file('image') != null) {
            $imagefile = $request->file('image');
            $allowedMimeTypes = ['image/jpeg','image/jpg','image/png'];
            $contentType = $imagefile->getClientMimeType();
            if(! in_array($contentType, $allowedMimeTypes) ){
              redirect()->back()->with('danger',"Le fichier choisi n'est pas une image");
            }
            else{
              $name = date('YmdHis') . "." .$request->file('image')->getClientOriginalExtension();
              $product->couverture = $request->file('image')->move('images',$name); 
            }     
          }
        } catch (\Throwable $th) {
       return redirect()->back()->with('danger',"Erreur lors de l'enregistrement de l'image couverture");
      }
      try {
        if ($request->hasFile('video')) {
          $file = $request->file('video');
          $allowedMimeTypes = ['video/mp4'];
          $contentType = $file->getClientMimeType();
          if(! in_array($contentType, $allowedMimeTypes) ){
            redirect()->back()->with('danger',"Le fichier choisi n'est pas un vidéo mp4");
          }
          $name = date('YmdHis') . "." .$request->file('video')->getClientOriginalExtension();
          $product->video = $request->file('video')->move('videos',$name); 
        } 
      } catch (\Throwable $th) {
        return redirect()->back()->with('danger',"Erreur lors de l'enregistrement du video");
      }
      $product->save();
      return redirect('admin/products')->with('success',$product->name.' '.'est modifiée avec succès');
    }
    public function autocompleteSearch(Request $request)
    {
      return Product::select('name')
          ->where('name', 'like', "%{$request->term}%")
          ->pluck('name');
    } 
    public function editMetadata($id)
    {   
     try {
         $product = Product::findOrFail($id);
         return view('dashboard.admin.products.metadata', ['product' => $product]);
     } catch (ModelNotFoundException $e) {
         return redirect('admin/products')->with('danger', "Produit n'existe pas.");
     }
    }
    public function updateMetadata($id,Request $request)
    {   
     try {
         $product = Product::findOrFail($id);
         $product->update($request->all());
         return redirect('admin/products')->with('success', "métadonnées enregistrées avec succès");
     } catch (ModelNotFoundException $e) {
         return redirect('admin/products')->with('danger', "Produit n'existe pas.");
     }
      
    }
   public function allProducts(){
    $products=Product::whereNotIn('id', [25,211,207])->where(function($query){
                   $query->where('hidden','!=', 1)
                    ->whereNotNull('image');
                    })->get();
     return view('site.search.search', ['products' => $products,'search' => "nothings"]);
   
   }
   
}