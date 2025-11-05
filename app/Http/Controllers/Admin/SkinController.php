<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Illuminate\Support\Collection;
use Illuminate\Support\Carbon;
use App\Models\Skintype;
use App\Models\Product;
class SkinController extends Controller
{
    function index(){
        $skins=Skintype::orderBy('id', 'desc')->paginate(8);
        return view('dashboard.admin.skintype.index')->with(['skins'=>$skins]);
    }
    public function storeblade() { 
      $nums=Skintype::all(); 
      return view('dashboard.admin.skintype.add', ['nums' => $nums]);
    }

    public function editblade($id){
      $skin = Skintype::where('id',$id)->first();
      $nums=Skintype::all();
      return view('dashboard.admin.skintype.update', ['skin' => $skin,'nums' => $nums]);
    }
   
    public function create(Request $request)
    {   
        $request->validate([
          'name' => 'required',
          'description'=> 'required',
          'trie'=> 'required',
        ],[
          'name.required' => 'le champ nom est obligatoire',
          'name.string' => 'le champ nom doit contenire seulement des lettres',
          'description.required' => 'le champ description est obligatoire',
          'trie.required' => 'le champ order est obligatoire',
        ]);
        try {
          $skin = new Skintype();
          $skin->name= $request->name;
          $skin->description= $request->description;
          if($request->model != null){
            $skin->model = $request->model;
          }
          else{
            if(Str::contains($request->name, ' '))
            { 
              $skin->model = str_replace(' ', '-', $request->name);
            }
            else
            { 
              $skin->model= $request->name;
            } 
          }
          if(Str::contains($skin->model, '&'))
          { 
            $skin->model = str_replace('&', 'et', $skin->model);
          }
          $skin->trie=$request->trie;
          if ($request->file('image') != null) {
              $name = date('YmdHis') . "." .$request->file('image')->getClientOriginalExtension();
              $path = $request->file('image')->move('images',$name);
          }
        } catch (\Throwable $th) {
         return redirect()->back()->with('danger','Erreur lors de la creation');
        }
         $skin->image = $path;
         $skin->meta_title=$skin->name;
         $skin->meta_description=$skin->description;  
         $skin->save();
        return redirect('admin/type-peaux')->with( 'success', "Le type de peau a été créé avec succès." );
        
    }
    public function update(Request $request, $id)
    {   
        $request->validate([
          'name' => 'required',
          'description'=> 'required',
          'trie'=> 'required',
        ],[
          'name.required' => 'le champ nom est obligatoire',
          'name.string' => 'le champ nom doit contenire seulement des lettres',
          'description.required' => 'le champ description est obligatoire',
          'trie.required' => 'le champ order est obligatoire',
        ]);
       try {
        $skin = Skintype::findOrFail($id);
         } catch (ModelNotFoundException $e) {
           return redirect()->back()->with('danger','type de paux non trouvé');
          }
        try {
            if ($request->file('image') != null) {
              $name = date('YmdHis') . "." .$request->file('image')->getClientOriginalExtension();
              $path = $request->file('image')->move('images',$name);
            }
            
          } catch (\Throwable $th) {
         return redirect()->back()->with('danger','Erreur lors de la creation');
        }
          $skin->name= $request->name;
          $skin->description= $request->description;
          if($request->model != null){
            $skin->model = $request->model;
          }
          $skin->trie=$request->trie;
          if(($request->file('image') != null))
          { $skin->image = $path;} 
          $skin->save();
        return redirect('admin/type-peaux')->with( 'success', "Les informations du type de peau ont été mises à jour avec succès." );
        
    }
    public function delete($id)
    {   
      try {
        $skin = Skintype::findOrFail($id);
      } catch (ModelNotFoundException $e) {
        return redirect( 'admin/type-peaux' )->with('danger', "Type de peau n'existe pas." );
      }
      $skin->delete();
      return redirect( 'admin/type-peaux' )->with('success', 'Type de peau supprimé avec succès.' );          
    }
    public function editMetadata($id)
    {   
     try {
         $skin = Skintype::findOrFail($id);
         return view('dashboard.admin.skintype.metadatas', ['skin' => $skin]);
     } catch (ModelNotFoundException $e) {
         return redirect('admin/type-peaux')->with('danger', "Type de peau n'existe pas.");
     }
    }
    public function updateMetadata($id,Request $request)
    {   
     try {
         $skin = Skintype::findOrFail($id);
         $skin->update($request->all());
         return redirect('admin/type-peaux')->with('success', "métadonnées enregistrées avec succès");
     } catch (ModelNotFoundException $e) {
         return redirect('admin/type-peaux')->with('danger', "Type de peau n'existe pas.");
     }
      
    }  
}
