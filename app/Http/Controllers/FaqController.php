<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Illuminate\Support\Collection;
use Illuminate\Support\Carbon;
use App\Models\Faq;
use App\Models\Categorie;
use Hash;
use Validator;
use Auth;
class FaqController extends Controller
{
   

    function index(){
        $faq=Faq::orderBy('id', 'desc')->paginate(8);
        return view('dashboard.admin.faqs.index')->with(['faqs'=>$faq]);
    }
    public function createBlade(){
        return view('dashboard.admin.faqs.add');
    }
        public function create(Request $request)
        {   
            $request->validate([
               'name' => 'required',
               'content'=> 'required',
               
            ],[
              'name.required' => 'le champs nom est obligatoir',
              'name.string' => 'le champs nom doit contenire seulement des lettres',
              'content.required' => 'le champs content est obligatoir',
             
            ]);
            
            Faq::create([
              'name'=> $request['name'],
              'content'=> $request ['content'],
            ]);
            
            
            return redirect( '/admin/faqs' )->with( 'success', 'Faq créé avec succès' ); 
            
        }
        
        public function edit($id){
          $faq = Faq::where('id',$id)->first();
          return view('dashboard.admin.faqs.edit', ['faq' => $faq]);
        }
          public function update(Request $request, $id)
           {   
              $request->validate([
                'name' => 'required',
                'content'=> 'required',
              ],[
                'name.required' => 'le champs nom est obligatoir',
                'name.string' => 'le champs nom doit contenire seulement des lettres',
                'content.required' => 'le champs content est obligatoir',
              ]);
             try {
                $faq = Faq::findOrFail($id);
               } catch (ModelNotFoundException $e) {
                 return redirect()->back()->with('fail','faq non trouvé');
                }
              $faq->name= $request->name;
              $faq->content= $request->content;
              $faq->save();
              return redirect('admin/faqs')->with( 'success', "Les informations du faq ont été mises à jour avec succès." );
              //return response()->json(['message'=>'Menu updated successfully.']);
            }
          
          public function delete($id)
          {   
              try {
                $new = Actualite::findOrFail($id);
              } catch (ModelNotFoundException $e) {
                  return redirect('admin/faqs')->with( 'danger', "faq n'existe pas." );
              }
              $new->delete();
              return redirect('admin/faqs')->with( 'success', 'faq supprimé avec succès.' );
          }
}
