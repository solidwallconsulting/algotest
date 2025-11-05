<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Http;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Illuminate\Support\Collection;
use Illuminate\Support\Carbon;
use App\Models\Blog;
use App\Models\Categorie;
use App\Models\Gamme;
use Hash;
use Validator;
use Auth;
class BrandController extends Controller
{
   //cats
    function indexCat(){
        $cats=Categorie::orderBy('id', 'desc')->paginate(8);
        return view('dashboard.admin.cats.cats')->with(['cats'=>$cats]);
    }
public function updateCats()
{
    // 1) Appel à l'API externe
    $response = $this->createSousMarqueApi();

    // 2) Vérification de la réponse HTTP
    if (! $response->successful()) {
        return redirect()->back()
            ->with('error', "Impossible de récupérer les sous-marques (HTTP {$response->status()})");
    }

    // 3) Décodage du JSON
    $marques = $response->json();

    if (! is_array($marques)) {
        return redirect()->back()
            ->with('error', 'Réponse API au format inattendu.');
    }

    // 4) Parcours des données
    foreach ($marques as $m) {
        $externalId = $m['_id'] ?? null;
        $name       = $m['name'] ?? null;

        if (! $externalId || ! $name) {
            continue; // On ignore si données incomplètes
        }

        // Recherche par UUID (créé à partir de _id)
        $cat = Categorie::where('uuid', $externalId)->first();

        if (! $cat) {
            $cat = new Categorie();
            $cat->uuid = $externalId; // → uuid généré depuis _id
        }

        // Mise à jour des champs
        $cat->name        = $name;
        $cat->meta_title  = $name;
        $cat->model       = Str::of($name)
            ->replace(' ', '-')
            ->replace('&', 'et')
            ->lower();

        $cat->description       = $m['description'] ?? '';
        $cat->meta_description  = $m['description'] ?? '';

        $cat->restrictedToPriviliged = $m['restrictedToPriviliged'] ?? false;
        $cat->__v                    = $m['__v'] ?? 0;

        $cat->save();
    }

    // 5) Retour avec message
    return redirect('admin/sous-marques')
        ->with('success', 'Les sous-marques ont été mises à jour avec succès.');
}
    public function editbladeCat($id){
      $cat = Categorie::where('id',$id)->first();
      return view('dashboard.admin.cats.catEdit', ['cat' => $cat]);
    }
    public function updateCat(Request $request, $id)
    {   
        $request->validate([
          'name' => 'required',
          'description'=> 'required',
        ],[
          'name.required' => 'le champs nom est obligatoir',
          'name.string' => 'le champs nom doit contenire seulement des lettres',
          'description.required' => 'le champs description est obligatoir',
        ]);
       try {
        $cat = Categorie::findOrFail($id);
         } catch (ModelNotFoundException $e) {
           return redirect()->back()->with('fail','sous marque non trouvé');
          }
        try {
            if ($request->file('image') != null) {
              $name = date('YmdHis') . "." .$request->file('image')->getClientOriginalExtension();
              $path = $request->file('image')->move('public/images',$name);
            }
            
          } catch (\Throwable $th) {
         return redirect()->back()->with('fail','Erreur lors de la creation');
        }
         $cat->name= $request->name;
         $cat->description= $request->description;
        if(($request->file('image') != null))
        { $cat->image = "public/".$path;}
         $cat->save();
        return redirect( 'admin/sous-marques' )->with( 'success', "Les informations du sous marque ont été mises à jour avec succès." );
        
    }

    public function createSousMarqueApi() {
      $theUrl = config('app.guzzle_test_url').'/brands';
      $response= Http::withHeaders([
          'session' => 'algovita',
          ])->get($theUrl);
      return $response;
    }
    public function editMetadata($id)
    {   
     try {
         $cat = Categorie::findOrFail($id);
         return view('dashboard.admin.cats.metadata', ['cat' => $cat]);
     } catch (ModelNotFoundException $e) {
         return redirect('admin/sous-marques')->with('danger', "catégorie n'existe pas.");
     }
    }
    public function updateMetadata($id,Request $request)
    {   
     try {
         $cat = Categorie::findOrFail($id);
         $cat->update($request->all());
         return redirect('admin/sous-marques')->with('success', "métadonnées enregistrées avec succès");
     } catch (ModelNotFoundException $e) {
         return redirect('admin/sous-marques')->with('danger', "catégorie n'existe pas.");
     }
      
    }
    function setHidden($id){
        try {
          $cat = Categorie::findOrFail($id);
          if($cat->hidden == 1)
          { $cat->hidden = 0;}
          else
          {$cat->hidden = 1;}
           $cat->save();
           return redirect()->back()->with('success', "La visibilité de la sous-marque  ".$cat->name." est changer avec succès." );  
        } catch (ModelNotFoundException $e) {
          return redirect('admin/sous-marques')->with('danger', "sous-marque n'existe pas.");
        }
        
    }  
}
