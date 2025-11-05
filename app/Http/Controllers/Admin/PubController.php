<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Pub;
class PubController extends Controller
{
    function index(){
        $pubs=Pub::orderBy('id', 'desc')->paginate(8);
        return view('dashboard.admin.pubs.index')->with(['pubs'=>$pubs]);
    }
    public function createBlade(){
        return view('dashboard.admin.pubs.add');
    }
    public function create(Request $request)
    {   
      $request->validate([
        'content'=> 'required',
        'link'=> 'required',
      ],[
         'content.required' => 'le champs description est obligatoir',
         'link.required' => 'le champs lien est obligatoir',
      ]);
      Pub::create([
        'content'=> $request ['content'],
        'link'=> $request ['link'],
      ]);
      return redirect( '/admin/pubs' )->with( 'success', 'Pub créé avec succès' ); 
            
    }
    public function editblade($id){
    $pub = Pub::where('id',$id)->first();
      return view('dashboard.admin.pubs.update', ['pub' => $pub]);
    }
    public function update(Request $request, $id)
    {   
      $request->validate([
        'content'=> 'required',
        'link'=> 'required',
      ],[
         'content.required' => 'le champs description est obligatoir',
         'link.required' => 'le champs lien est obligatoir',
      ]);
       try {
           $pub = Pub::findOrFail($id);
           $pub->content= $request->content;
           $pub->link=$request->link;
           $pub->save();
        } catch (ModelNotFoundException $e) {
           return redirect()->back()->with('danger','promotion non trouvé');
        }
          
        return redirect('admin/pubs')->with( 'success', "Les informations du promotions ont été mises à jour avec succès." );
        
    }
    public function delete($id)
    {   
        try {
            $pub = Pub::findOrFail($id);
        } catch (ModelNotFoundException $e) {
        return redirect( 'admin/pubs' )->with( 'danger', "promotion n'existe pas." );
        }
        $pub->delete();
        return redirect( 'admin/pubs' )->with( 'success', 'promotion supprimé avec succès.' );
   }
          
}
