<?php

namespace App\Http\Controllers\Admin;
use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Str;
use Illuminate\Support\Collection;
use Illuminate\Support\Carbon;
use App\Models\Setting;
use App\Models\Pack;
use App\Models\Product;
use App\Models\Gamme;
use Hash;
use Validator;
use Auth;

class PackController extends Controller
{
    function index(Request $request){
        if($request->search != null){ 
            $packs=Pack::where('name','like', '%'.$request->search.'%')->orderBy('id', 'desc')->paginate(10);
        }    
        else{ 
            $packs=Pack::orderBy('id', 'desc')->paginate(10);
            //$packs=Pack::whereNotNull("gamme_id")->orderBy('id', 'desc')->paginate(10);
        }  
        $gammes = Gamme::orderBy('id', 'desc')->get();
     
      return view('dashboard.admin.packs.index')->with(['packs'=>$packs,'gammes'=>$gammes]);
    }
    
    public function updatePacks()
{
    $setting = Setting::findOrFail(1);
    $response = $this->createPackApi();

    if (! $response->successful()) {
        return redirect('/admin/packs')
            ->with('error', "Impossible de récupérer les packs ({$response->status()})");
    }

    $cargos = $response->json(); // tableau associatif

    // Vérification rapide
    if (! is_array($cargos)) {
        return redirect('/admin/packs')
            ->with('error', 'Format inattendu de la réponse API');
    }

    foreach ($cargos as $cargo) {
        // 1) Trouver ou créer
        $pack = Pack::firstOrNew(['uuid' => $cargo['_id']]);

        // 2) Remplir les champs
        $pack->name   = str_replace('/', '-', $cargo['name']);
        $pack->meta_title       = $pack->name;
        $pack->model = str_replace([' ', '&', '%'], ['-', 'et', 'percent'], $pack->name);
        $pack->price            = $cargo['price'];
        $pack->specialPrice     = round($pack->price * (1 - $setting->percentage_vip/100), 2);
        $pack->description      = $cargo['description'] ?? $pack->description;
        $pack->meta_description = $pack->description;
        $pack->freeDelivery     = $cargo['freeDelivery'] ?? 0;
        //$pack->hidden           = 0;

        // 3) Gestion de la gamme
        if (! empty($cargo['category']['_id'] ?? null)) {
            $cat = Gamme::where('uuid', $cargo['category']['_id'])->first();
            $pack->gamme_id = $cat->id ?? null;
        }
        else{
            $pack->gamme_id = null;
        }

        // 4) Gestion du discount
        if (! empty($cargo['discount'])
            && $cargo['discount']['discountEnabled'] === true
            && now()->between(
                $cargo['discount']['discountStartDate'],
                $cargo['discount']['discountEndDate']
            )
        ) {
            $d                    = $cargo['discount']['discount'];
            $pack->discount       = $d;
            $pack->discountPrice  = round($pack->price * (1 - $d/100), 2);
            $pack->discountStartDate = $cargo['discount']['discountStartDate'];
            $pack->discountEndDate   = $cargo['discount']['discountEndDate'];
            $pack->discountEnabled   = 1;
            $pack->specialPriceDiscount = round($pack->specialPrice * (1 - $d/100), 2);
        } else {
            $pack->discount = null;
            $pack->discountEnabled       = 0;
            $pack->discountPrice         = null;
            $pack->discountStartDate     = null;
            $pack->discountEndDate       = null;
            $pack->specialPriceDiscount  = null;
        }

        $pack->save();

        // 5) Relations produits si nécessaire
        if (! empty($cargo['products'])) {
            $ids = [];
            foreach ($cargo['products'] as $p) {
                $uid = $p['product']['_id'] ?? null;
                if ($uid && $prod = Product::where('uuid', $uid)->first()) {
                    $ids[] = $prod->id;
                }
            }
            $pack->products()->sync($ids);
        }
    }

    return redirect('/admin/packs')
        ->with('success', 'La liste des packs a bien été mise à jour');
}

    public function createPackApi() {
        $theUrl = config('app.guzzle_test_url').'/packs';
        $response= Http::withHeaders([
            'session' => 'algovita',
            ])->get($theUrl);
        return $response;
    } 

    function editBlade($id){
        $pack=Pack::where('id',$id)->first();
        $gammes =Gamme::all();
        return view('dashboard.admin.packs.edit', ['pack' => $pack,'gammes' => $gammes]);
    }
    function update($id,Request $request){
        try {
            $pack=Pack::findOrFail($id);
        } 
        catch (ModelNotFoundException $e) {
            return redirect()->back()->with('danger','pack non trouvé');
        }
        try {
            if ($request->file('image') != null) {
              $name = date('YmdHis') . "." .$request->file('image')->getClientOriginalExtension();
              $path = $request->file('image')->move('images',$name);
              $pack->image=$path;
            }
            
          } catch (\Throwable $th) {
         return redirect()->back()->with('danger','Erreur lors de la creation');
        }
        $pack->name=$request->name;
        $pack->description=$request->description;
        $pack->gamme_id=$request->gamme_id;
        $pack->save();
        return redirect('admin/packs')->with('success',$pack->name.' '.'est modifiée avec succès');
    }
   
    function showHide($id){
        $pack=Pack::where('id', $id)->first();
        if($pack->hidden == 1)
        { $pack->hidden = 0;}
        else
        {$pack->hidden = 1;}
        $pack->save();
        return redirect()->back()->with('success', "La visibilité du pack ".$pack->name." est changer avec succès." );  
    }
   
    function listHidden(){
        $packs=Pack::where('hidden',1)->orderBy('id', 'desc')->paginate(10);
        $data="Packs invisible";
        $gammes = Gamme::all();
      return view('dashboard.admin.packs.filter')->with(['packs'=>$packs,'data'=>$data,'gammes'=>$gammes]);
    }
    function listNotHidden(){
        $packs=Pack::where('hidden',0)->orderBy('id', 'desc')->paginate(10);
        $data="Packs visible";
        $gammes = Gamme::all();
      return view('dashboard.admin.packs.filter')->with(['packs'=>$packs,'data'=>$data,'gammes'=>$gammes]);
    }
    function listByGamme($id){
      $packs=Pack::where('gamme_id',$id)->orderBy('id', 'desc')->paginate(10);
      $gammes = Gamme::all();
      $gamme= Gamme::where('id', $id)->first();
      $data="Tous les packs";
      return view('dashboard.admin.packs.filter')->with(['packs'=>$packs,'data'=>$data,'gammes'=>$gammes]);
    }
    function editVideoBlade($id){
      $pack=Pack::where('id',$id)->first();
      return view('dashboard.admin.packs.video', ['pack' => $pack]);
    }
    function updateVideo($id,Request $request){
      try {
        $pack=Pack::findOrFail($id);
          if($request->hasFile('video')){ 
            if($request->file('image') == null){ 
              return redirect()->back()->with('danger',"l'image de couverture est requise");
            }
          }
      } 
      catch (ModelNotFoundException $e) {
          return redirect()->back()->with('danger','pack non trouvé');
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
              $pack->couverture = $request->file('image')->move('images',$name); 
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
          $pack->video = $request->file('video')->move('videos',$name); 
        } 
      } catch (\Throwable $th) {
        return redirect()->back()->with('danger',"Erreur lors de l'enregistrement du video");
      }
      $pack->save();
      return redirect('admin/packs')->with('success',$pack->name.' '.'est modifiée avec succès');
    }
    public function autocompleteSearch(Request $request)
    {
      return Pack::select('name')
          ->where('name', 'like', "%{$request->term}%")
          ->pluck('name');
    }  
    public function editMetadata($id)
    {   
     try {
         $pack=Pack::findOrFail($id);
         return view('dashboard.admin.packs.metadata', ['pack' => $pack]);
     } catch (ModelNotFoundException $e) {
         return redirect('admin/packs')->with('danger', "Produit n'existe pas.");
     }
    }
    public function updateMetadata($id,Request $request)
    {   
     try {
         $pack=Pack::findOrFail($id);
         $pack->update($request->all());
         return redirect('admin/packs')->with('success', "métadonnées enregistrées avec succès");
     } catch (ModelNotFoundException $e) {
         return redirect('admin/packs')->with('danger', "Produit n'existe pas.");
     }
      
    }  
    function best($id){
      try {
        $pack=Pack::findOrFail($id);
        if($pack->bestSeller == false)
        {$pack->bestSeller=true;}
        else
        { $pack->bestSeller=false;}
        $pack->save();
        return redirect('admin/packs')->with('success',"Information du pack est mis à jour avec succès");
      } catch (ModelNotFoundException $e) {
        return redirect('admin/packs')->with('danger', "Pack n'existe pas.");
      }
     
    }   
   
}
