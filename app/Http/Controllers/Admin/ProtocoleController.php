<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Illuminate\Support\Collection;
use Illuminate\Support\Carbon;
use App\Models\Protocole;
use App\Models\Video;
use App\Models\Categorie;
use App\Models\Gamme;
use Hash;
use Validator;
use Auth;
class ProtocoleController extends Controller
{  

    function createBlade(){
        return view('dashboard.admin.protocoles.add');
     }
    function index(){
        $protocoles= Protocole::all();
            return view('dashboard.admin.protocoles.index', ['protocoles' => $protocoles]);
     }
    public function create(Request $request)
    {   
            $request->validate([
               'name' => 'required',
               'content'=> 'required',
            ],[
              'name.required' => 'le champs nom est obligatoir',
              'name.string' => 'le champs nom doit contenire seulement des lettres',
              'content.required' => 'le champs contenus est obligatoir',
            ]);
            
            try {
              if ($image = $request->file('image')) {
              $name = date('YmdHis') . "." .$request->file('image')->getClientOriginalExtension();
              $path = $request->file('image')->move('images',$name);
              }
            } catch (\Throwable $th) {
              return redirect()->back()->with('fail','Erreur lors de la création');
            }
            Protocole::create([
              'name'=> $request['name'],
              'content'=> $request ['content'],
              'image' => $path,
            ]);
            
            
            return redirect( '/admin/protocoles' )->with( 'success', 'Page créé avec succès' ); 
            
    }
        public function edit($id){
            $protocole = Protocole::where('id',$id)->first();
            return view('dashboard.admin.protocoles.edit', ['protocole' => $protocole]);
        }
        public function update(Request $request, $id)
        {   
                $request->validate([
                  'name' => 'required',
                  'content'=> 'required',
                ],[
                  'name.required' => 'le champs nom est obligatoir',
                  'name.string' => 'le champs nom doit contenire seulement des lettres',
                  'content.required' => 'le champs contenus est obligatoir',
                ]);
               try {
                  $page = Protocole::findOrFail($id);
                 } catch (ModelNotFoundException $e) {
                   return redirect()->back()->with('fail','page non trouvé');
                  }
                try {
                    if ($request->file('image') != null) {
                      $name = date('YmdHis') . "." .$request->file('image')->getClientOriginalExtension();
                      $path = $request->file('image')->move('images',$name);
                    }
                    
                  } catch (\Throwable $th) {
                 return redirect()->back()->with('fail','Erreur lors de la creation');
                }
                $page->name= $request->name;
                /*$page->model= $request->model;*/
                $page->content= $request->content;
                if(($request->file('image') != null))
                {$page->image = $path;}
                $page->save();
                return redirect( 'admin/protocoles' )->with( 'success', "Les informations du page ont été mises à jour avec succès." );
                //return response()->json(['message'=>'Menu updated successfully.']);
            }

            public function delete($id)
            {   
                try {
                    $protocole=Protocole::findOrFail($id);
                } catch (ModelNotFoundException $e) {
                    return redirect( 'admin/protocoles' )->with( 'danger', "PROTOCOLE n'existe pas." );
                }
                $PROTOCOLE->delete();
                return redirect( 'admin/protocoles' )->with( 'success', 'PROTOCOLE supprimé avec succès.' );  
            }
}
