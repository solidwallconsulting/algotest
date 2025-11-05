<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Illuminate\Support\Collection;
use Illuminate\Support\Carbon;
use App\Models\Type;
use App\Models\Soin;
use App\Models\Pack;
class SoinController extends Controller
{
    function index(){
        $packs=Pack::all();
        $soins=Type::orderBy('id', 'Asc')->paginate(10);
        return view('dashboard.admin.soins.index')->with(['mysoins'=>$soins,'packs'=>$packs]);
    }
    function storeBlade(){
      $nums=Type::all();
      return view('dashboard.admin.soins.create')->with(['nums' => $nums]);
    }
    public function store(Request $request)
    {   
        $request->validate([
          'name' => 'required',
          'soin_id' => 'required',
          'image'=> 'required|mimes:jpg,png,jpeg',
          'trie'=> 'required',
        ],[
          'name.required' => 'Le champs nom est obligatoire',
          'name.string' => 'Le champs nom doit contenire seulement des lettres',
          'soin_id.required' => 'le champs type de soin est obligatoire',
          'image.required' => 'Le champs image est obligatoire',
          'image.mimes' => "Le champs image doit avoir l'une des extensions (jpg,png,jpeg)",
          'trie.required' => 'Le champs ordre est obligatoire',
        ]);
        $soin = new Type();
        $soin->name= $request->name;
        $soin->soin_id=$request->soin_id;
        $soin->trie=$request->trie;
        if($request->model == null){
          if(Str::contains($request->name, ' '))
          { 
            $soin->model = str_replace(' ', '-', $request->name);
          }
          else
          { 
            $soin->model= $request->name;
          }
        }
        else{ 
            $soin->model= $request->name;
        }
        if(Str::contains($soin->model, '&'))
          { 
            $soin->model = str_replace('&', 'et', $soin->model);
          }
        try {
            if ($request->file('image') != null) {
              $name = date('YmdHis') . "." .$request->file('image')->getClientOriginalExtension();
              $path = $request->file('image')->move('images',$name);
              $soin->image = $path;
            }
            
          } catch (\Throwable $th) {
         return redirect()->back()->with('danger','Erreur lors de la creation');
        }
        $soin->save();
        $soin->meta_title=$soin->name;
        $soin->meta_description=$soin->name;   
        return redirect('admin/soins')->with('success', "Le soin à été créé avec succès" );
        
    }
    public function editblade($id){
      $soin = Type::where('id',$id)->first();
      $mysoins =Soin::all();
      $nums=Type::all();
      return view('dashboard.admin.soins.update', ['soin' => $soin,'mysoins' => $mysoins,'nums' => $nums]);
    }
    public function update(Request $request, $id)
    {   
        $request->validate([
          'name' => 'required',
          'soin_id' => 'required',
          'trie'=> 'required',
        ],[
          'name.required' => 'le champs nom est obligatoire',
          'name.string' => 'le champs nom doit contenire seulement des lettres',
          'soin_id.required' => 'le champs type de soin est obligatoire',
          'trie.required' => 'Le champs ordre est obligatoire',
        ]);
       try {
        $soin = Type::findOrFail($id);
         } catch (ModelNotFoundException $e) {
           return redirect()->back()->with('danger','type de soin non trouvé');
          }
        try {
            if ($request->file('image') != null) {
              $name = date('YmdHis') . "." .$request->file('image')->getClientOriginalExtension();
              $path = $request->file('image')->move('images',$name);
            }
            
          } catch (\Throwable $th) {
         return redirect()->back()->with('danger','Erreur lors de la creation');
        }
          $soin->name= $request->name;
          $soin->soin_id=$request->soin_id;
          $soin->trie=$request->trie;
          if($request->model == null){
            if(Str::contains($request->name, ' '))
            { 
              $soin->model = str_replace(' ', '-', $request->name);
            }
            else
            { 
              $soin->model= $request->name;
            }
          }
        if(($request->file('image') != null))
        {  $soin->image = $path;}
        $soin->save();
        return redirect('admin/soins')->with( 'success', "Les informations du type de soin ont été mises à jour avec succès." );
        
    }
    public function delete($id)
    {   
      try {
        $soin = Type::findOrFail($id);
      } catch (ModelNotFoundException $e) {
        return redirect( 'admin/soins' )->with('danger', "Soin n'existe pas." );
      }
      $soin->delete();
      return redirect( 'admin/soins' )->with('success', 'Soin supprimé avec succès.' );          
    }
    public function editMetadata($id)
    {   
       try {
           $soin = Type::findOrFail($id);
           return view('dashboard.admin.soins.metadata', ['soin' => $soin]);
       } catch (ModelNotFoundException $e) {
           return redirect('admin/soins')->with('danger', "Soin n'existe pas.");
       }
    }
    public function updateMetadata($id,Request $request)
    {   
       try {
           $soin = Type::findOrFail($id);
           $soin->update($request->all());
           return redirect('admin/soins')->with('success', "métadonnées enregistrées avec succès");
       } catch (ModelNotFoundException $e) {
           return redirect('admin/soins')->with('danger', "Soin n'existe pas.");
       }
        
    }
    public function updateAll(Request $request)
    {   
       try {
           $soins = Type::all();
           foreach($soins as $soin){ 
            $soin->meta_title=$soin->name;
            $soin->meta_description=$soin->name;
            $soin->save();
           }
          
           return redirect('admin/soins')->with('success', "métadonnées enregistrées avec succès");
       } catch (ModelNotFoundException $e) {
           return redirect('admin/soins')->with('danger', "Soin n'existe pas.");
       }
        
    }  
  //Type de Soin 

  public function indexTypeSoin(){
      $soins=Soin::orderBy('id', 'Asc')->paginate(10);
      return view('dashboard.admin.type.index')->with(['mysoins'=>$soins]);
  }
  public function createTypeSoin(Request $request)
  {   
      $request->validate([
        'name' => 'required|string',
      ],[
        'name.required' => 'Le champs nom est obligatoire',
        'name.string' => 'Le champs nom doit contenire seulement des lettres',
      ]);
      $soin = new Soin();
      $soin->name= $request->name;
      if(Str::contains($request->name, ' '))
          { 
            $soin->model = str_replace(' ', '-', $request->name);
          }
          else
          { 
            $soin->model= $request->name;
          }
      $soin->save(); 
      return redirect('admin/types')->with('success', "Le type de soin à été créé avec succès" );
      
  }
  public function editTypeSoinblade($id){
    $type = Soin::where('id',$id)->first();
    return view('dashboard.admin.type.update', ['type' => $type]);
  }
  public function updateTypeSoin(Request $request, $id)
  {   
      $request->validate([
        'name' => 'required|string',
      ],[
        'name.required' => 'le champs nom est obligatoire',
        'name.string' => 'le champs nom doit contenire seulement des lettres',
      ]);
     try {
      $soin = Soin::findOrFail($id);
       } catch (ModelNotFoundException $e) {
         return redirect()->back()->with('danger','type de soin non trouvé');
        }
        $soin->name= $request->name;
        if(Str::contains($request->name, ' '))
        { 
          $soin->model = str_replace(' ', '-', $request->name);
        }
        else
        { 
          $soin->model= $request->name;
        }
        $soin->save();
      return redirect('admin/types')->with( 'success', "Les informations du type de soin ont été mises à jour avec succès." );
      
  }
  public function deleteTypeSoin($id)
  {   
    try {
      $soin = Soin::findOrFail($id);
    } catch (ModelNotFoundException $e) {
      return redirect( 'admin/types' )->with('danger', "Type de Soin n'existe pas." );
    }
    $soin->delete();
    return redirect( 'admin/types' )->with('success', 'Type de Soin supprimé avec succès.' );          
  }
 

}
