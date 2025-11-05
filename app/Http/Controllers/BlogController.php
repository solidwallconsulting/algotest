<?php

namespace App\Http\Controllers;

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
class BlogController extends Controller
{
    function index(){
      $bloges=Blog::whereNotIn('id', [3,4,5,6])->orderBy('id', 'desc')->paginate(8);
      return view('dashboard.admin.blogs.index')->with(['bloges'=>$bloges]);
    }
    function indexArticle(){
      $bloges=Blog::whereIn('id', [3,4,5,6])->orderBy('id', 'desc')->paginate(8);
      return view('dashboard.admin.articles.index')->with(['bloges'=>$bloges]);
    }
    public function createBlade(){
        return view('dashboard.admin.blogs.add');
    }
    public function create(Request $request)
    {   
      $request->validate([
        'titre' => 'required',
        'description'=> 'required',
        'image'=> 'required|mimes:jpg,png,jpeg',
      ],[
        'titre.required' => 'le champs nom est obligatoir',
        'titre.string' => 'le champs nom doit contenire seulement des lettres',
        'description.required' => 'le champs description est obligatoir',
        'image.required' => 'le champs image est obligatoir',
      ]);
            
      try {
        if ($image = $request->file('image')) {
              $name = date('YmdHis') . "." .$request->file('image')->getClientOriginalExtension();
              $path = $request->file('image')->move('public/images',$name);
        }
      } catch (\Throwable $th) {
        return redirect()->back()->with('fail','Erreur lors de la création');
      }
              
      Blog::create([
       'titre'=> $request['titre'],
       'description'=> $request ['description'],
       'image' => "public/".$path,
      ]);
     return redirect( '/admin/blogs' )->with( 'success', 'Blog créé avec succès' ); 
    }
        
    public function edit($id){
      $blog = Blog::where('id',$id)->first();
      return view('dashboard.admin.blogs.edit', ['blog' => $blog]);
    }
    public function update(Request $request, $id)
    {   
      $request->validate([
        'titre' => 'required',
        'description'=> 'required',
      ],[
        'titre.required' => 'le champs nom est obligatoir',
        'titre.string' => 'le champs nom doit contenire seulement des lettres',
        'description.required' => 'le champs description est obligatoir',
        'imageUpdate.required' => 'le champs image est obligatoir',
      ]);
     try {
        $blog = Blog::findOrFail($id);
       } catch (ModelNotFoundException $e) {
         return redirect()->back()->with('fail','blog non trouvé');
        }
      try {
          if ($request->file('image') != null) {
            $name = date('YmdHis') . "." .$request->file('image')->getClientOriginalExtension();
            $path = $request->file('image')->move('public/images',$name);
          }
          
        } catch (\Throwable $th) {
       return redirect()->back()->with('fail','Erreur lors de la creation');
      }
      $blog->titre= $request->titre;
      $blog->description= $request->description;
      if(($request->file('image') != null))
      {$blog->image = "public/".$path;}
      $blog->save();
      return redirect( 'admin/blogs' )->with( 'success', "Les informations du blog ont été mises à jour avec succès." );
      //return response()->json(['message'=>'Menu updated successfully.']);         
    }
          
   public function delete($id)
   {   
    try {
      $blog = Blog::findOrFail($id);
    } catch (ModelNotFoundException $e) {
        return redirect( 'admin/blogs' )->with( 'danger', "blog n'existe pas." );
    }
    $blog->delete();
    return redirect( 'admin/blogs' )->with( 'success', 'blog supprimé avec succès.' );          
  }
          
          
    
    
}
