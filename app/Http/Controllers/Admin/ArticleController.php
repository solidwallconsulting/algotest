<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Illuminate\Support\Collection;
use Illuminate\Support\Carbon;
use App\Models\Page;
use App\Models\Video;
use App\Models\Article;
use App\Models\Blog;
use Hash;
use Validator;
use Auth;
class ArticleController extends Controller
{
    public function index(){
        $bloges=Blog::whereIn('id', [3,4,5,6])->orderBy('id', 'desc')->paginate(8);
        return view('dashboard.admin.articles.index')->with(['bloges'=>$bloges]);
      }
    public function edit($id){
        $blog = Blog::where('id',$id)->first();
        return view('dashboard.admin.articles.edit', ['blog' => $blog]);
    }
    public function update(Request $request, $id){   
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
              $path = $request->file('image')->move('images',$name);
            }
            
        } catch (\Throwable $th) {
         return redirect()->back()->with('fail','Erreur lors de la creation');
        }
         $blog->titre= $request->titre;
         $blog->description= $request->description;
         if(($request->file('image') != null))
          {$blog->image = $path;}
          $blog->save();
          return redirect('admin/articles')->with( 'success', "Les informations du blog ont été mises à jour avec succès." );
         //return response()->json(['message'=>'Menu updated successfully.']);         
    }
            
     public function delete($id)
     {   
      try {
        $blog = Blog::findOrFail($id);
      } catch (ModelNotFoundException $e) {
          return redirect( 'admin/articles' )->with( 'danger', "blog n'existe pas." );
      }
      $blog->delete();
      return redirect( 'admin/articles' )->with( 'success', 'blog supprimé avec succès.' );          
    }
}
