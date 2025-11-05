<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Str;
use Illuminate\Support\Collection;
use Illuminate\Support\Carbon;
use App\Models\Blog;
use App\Models\Categorie;
use App\Models\Gamme;
use Hash;
use Validator;
use Auth;
class GammeController extends Controller
{
    //gamme
    function indexGamme(){
        $gammes = Gamme::orderBy('id', 'desc')->get();
        return view('dashboard.admin.gammes.gammes')->with(['gammes'=>$gammes]);
    }

public function updateGammes()
{
    $response = $this->createGammeApi();

    // 1) Vérification du succès HTTP
    if (! $response->successful()) {
        return redirect()->back()
            ->with('error', "Échec de récupération des gammes ({$response->status()})");
    }

    // 2) Décodage JSON
    $gammes = $response->json();

    if (! is_array($gammes)) {
        return redirect()->back()
            ->with('error', 'Format inattendu de la réponse API.');
    }

    // 3) Traitement des gammes
    foreach ($gammes as $g) {
        $externalId = $g['_id'] ?? null;
        $name       = $g['name'] ?? null;

        // Ignorer les entrées sans _id
        if (! $externalId) {
            continue;
        }

        // Rechercher ou créer une gamme à partir du uuid
        $gamme = Gamme::firstOrNew(['uuid' => $externalId]);

        // Mise à jour des champs de base
        $gamme->uuid        = $externalId; // toujours
        $gamme->name        = $name ?? '-----';
        $gamme->meta_title  = $name ?? '-----';
        $gamme->model       = $name
            ? Str::of($name)->replace(' ', '-')->replace('&', 'et')->lower()
            : '-----';

        // Champs booléens / numériques
        $gamme->restrictedToPriviliged = $g['restrictedToPriviliged'] ?? false;
        $gamme->applyLevelDiscount     = $g['applyLevelDiscount'] ?? false;

        // Texte
        if (!empty($g['function'])) {
            $gamme->function = substr($g['function'], 0, 255);
        }

        if (!empty($g['description'])) {
            $gamme->description      = $g['description'];
            $gamme->meta_description = $g['description'];
        }

        // Lien à une catégorie (via uuid)
        if (!empty($g['brand'])) {
            $cat = Categorie::where('uuid', $g['brand'])->first();
            $gamme->categorie_id = $cat?->id;
        }

        // Types de peau concaténés
        if (!empty($g['skinTypes']) && is_array($g['skinTypes'])) {
            $gamme->skin = collect($g['skinTypes'])->implode(' ');
        }

        // Note : `hidden` géré ailleurs — non pris depuis API

        // Sauvegarde
        $gamme->save();
    }

    return redirect()->back()->with('success', 'Mise à jour des gammes effectuée avec succès.');
}

      function homepage($id){
        $gamme = Gamme::where('id',$id)->first();
        if( $gamme->show == false)
          {$gamme->show=true;}
        else
        { $gamme->show=false;}
          $gamme->save();
        return redirect( 'admin/gammes' )->with( 'success', "Les informations du gamme ont été mises à jour avec succès." );
      }

      public function editbladeGamme($id){
        $gamme = Gamme::where('id',$id)->first();
        $categories = Categorie::all();
        return view('dashboard.admin.gammes.gammeEdit', ['gamme' => $gamme,'categories' => $categories]);
      }
      public function updateGamme(Request $request, $id)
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
          $gamme = Gamme::findOrFail($id);
           } catch (ModelNotFoundException $e) {
             return redirect()->back()->with('fail','gamme non trouvé');
            }
          try {
              if ($request->file('image') != null) {
                $name = date('YmdHis') . "." .$request->file('image')->getClientOriginalExtension();
                $path = $request->file('image')->move('images',$name);
              }
              
            } catch (\Throwable $th) {
           return redirect()->back()->with('fail','Erreur lors de la creation');
          }
          $gamme->name= $request->name;
          if(isset($request->categorie_id)){
            $gamme->categorie_id = $request->categorie_id;
          }
          if(($request->file('image') != null))
          { $gamme->image = $path;}
           $gamme->save();
          return redirect('admin/gammes')->with( 'success', "Les informations du gamme ont été mises à jour avec succès." );
      }
      public function createGammeApi() {
        $theUrl = config('app.guzzle_test_url').'/categories';
        $response= Http::withHeaders([
            'session' => 'algovita',
            ])->get($theUrl);
        return $response;
      }
      public function editMetadata($id)
      {   
       try {
           $gamme = Gamme::findOrFail($id);
           return view('dashboard.admin.gammes.metadata', ['gamme' => $gamme]);
       } catch (ModelNotFoundException $e) {
           return redirect('admin/gammes')->with('danger', "Produit n'existe pas.");
       }
      }
      public function updateMetadata($id,Request $request)
      {   
       try {
           $gamme = Gamme::findOrFail($id);
           $gamme->update($request->all());
           return redirect('admin/gammes')->with('success', "métadonnées enregistrées avec succès");
       } catch (ModelNotFoundException $e) {
           return redirect('admin/gammes')->with('danger', "Gamme n'existe pas.");
       }
        
      }  
      function showHideInMenu($id){
        try {
          $gamme = Gamme::findOrFail($id);
          if($gamme->hidden == 1)
          { $gamme->hidden = 0;}
          else
          {$gamme->hidden = 1;}
           $gamme->save();
           return redirect()->back()->with('success', "La visibilité de la gamme  ".$gamme->name." est changer avec succès." );  
        } catch (ModelNotFoundException $e) {
          return redirect('admin/gammes')->with('danger', "Gamme n'existe pas.");
        }
       
        
    }  
}
