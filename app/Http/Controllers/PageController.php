<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Illuminate\Support\Collection;
use Illuminate\Support\Carbon;
use App\Models\Page;
use App\Models\Video;
use App\Models\Protocole;
use App\Models\Categorie;
use App\Models\Gamme;
use Hash;
use Validator;
use Auth;
class PageController extends Controller
{
    function index(){
        $pages=Page::orderBy('id', 'desc')->where('id','!=',5)->where('id','!=',8)->where('id','!=',9)->paginate(8);
        return view('dashboard.admin.pages.index')->with(['pages'=>$pages]);
    }
    public function createBlade(){
        return view('dashboard.admin.pages.add');
    }
    
    public function protocoleCelebreIndex(){
      $page = Page::where('id',5)->first();
      $protocoles = Protocole::all();
      return view('site.home.protocoleCelebre', ['page' => $page,'protocoles'=>$protocoles]);
    }
    public function protocoleCelebreVideo($name){
      $page = Page::where('id',5)->first();
      $protocole = Protocole::where('name','LIKE', '%'.$name.'%')->first();
      $videos= Video::where('protocole_id',$protocole->id)->get();
      return view('site.home.contentPcelebre', ['videos' => $videos,'protocole'=>$protocole]);
    }
    public function protocoleCelebre(){
      $page = Page::where('id',5)->first();
      return view('dashboard.admin.pages.editP', ['page' => $page]);
    }
    public function updateP(Request $request){
      
      $request->validate([
        'content'=> 'required',
      ],[
        'content.required' => 'le champs contenus est obligatoir',
      ]);
     try {
         $page = Page::where('id',5)->first();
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
      $page->content= $request->content;
      $page->footer= $request->footer;
      if(($request->file('image') != null))
      {$page->image = $path;}
      $page->save();
      return redirect('admin/protocole-célèbre')->with( 'success', "Les informations du page ont été mises à jour avec succès." );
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
              
            Page::create([
              'name'=> $request['titre'],
              'model'=> $request['model'],
              'content'=> $request ['description'],
              'image' => $path,
            ]);
            
            
            return redirect( '/admin/pages' )->with( 'success', 'Page créé avec succès' ); 
            
    }
        public function edit($id){
            $page = Page::where('id',$id)->first();
            return view('dashboard.admin.pages.edit', ['page' => $page]);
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
                  $page = Page::findOrFail($id);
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
                $page->model= $request->model;
                $page->content= $request->content;
                $page->footer= $request->footer;
                if(($request->file('image') != null))
                {$page->image = $path;}
                $page->save();
                return redirect( 'admin/pages' )->with( 'success', "Les informations du page ont été mises à jour avec succès." );
                //return response()->json(['message'=>'Menu updated successfully.']);
            }
}
