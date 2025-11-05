<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Video;
use App\Models\Protocole;
use Hash;
use Validator;
use Auth;
class VideoController extends Controller
{
    function createBlade(){
       $protocoles= Protocole::all();
       return view('dashboard.admin.videos.add', ['protocoles' => $protocoles]);
    }
    function create(Request $request){
       
        $request->validate([
            //'subtitle',
            'name' => 'required',
            'link'=> 'required',
            'image'=> 'required',
        ],[
            'name.required' => 'le champs name est obligatoir',
            'link.required' => 'le champs titre doit contenire seulement des lettres',
            'image.required' => 'le champs type est obligatoir',
        ]);      
        $video= new Video();
        if ($request->hasFile('image')) {
            $imagefile = $request->file('image');
            $allowedMimeTypes = ['image/jpeg','image/jpg','image/png'];
            $contentType = $imagefile->getClientMimeType();
            if(! in_array($contentType, $allowedMimeTypes) ){
                redirect('admin/videos')->with('danger',"Le fichier choisi n'est pas une image");
            }
            else{
                $name = date('YmdHis') . "." .$request->file('image')->getClientOriginalExtension();
                $video->image = $request->file('image')->move('images',$name); 
            }     
        }
        
        $video->name= $request->name;
        $video->description= $request->description;
        $video->link= $request->link;
        $video->protocole_id= $request->protocole_id;
        if($video->save())
         return redirect('admin/videos')->with('success','Vidéo a été ajouter avec succès');
        else
         return redirect('admin/videos')->with('fail',"Erreur lors de l'insertion");
    }
    
    function index(){
        $videos=Video::orderBy('id', 'DESC')->paginate(10);
        return view('dashboard.admin.videos.index', ['videos' => $videos]);   
    }

    function editblade($id, Request $request){
        $video=Video::where('id', $id)->first();
        $protocoles= Protocole::all();
        return view('dashboard.admin.videos.edit', ['video' => $video,'protocoles' => $protocoles]);
        
    }
    
    function update($id, Request $request){
        $request->validate([
            //'subtitle',
            'name' => 'required',
            'link'=> 'required',
        ],[
            'name.required' => 'le champs titre est obligatoir',
            'link.required' => 'le champs titre doit contenire seulement des lettres',
        ]);   
        $video=Video::where('id', $id)->first();
        if($request->hasFile('image')){
            
                $imagefile = $request->file('image');
                $allowedMimeTypes = ['image/jpeg','image/jpg','image/png'];
                $contentType = $imagefile->getClientMimeType();
                if(! in_array($contentType, $allowedMimeTypes) ){
                  redirect('admin/videos')->with('danger',"Le fichier choisi n'est pas une image");
                }
                  $name = date('YmdHis') . "." .$request->file('image')->getClientOriginalExtension();
                  $video->image = $request->file('image')->move('images',$name); 
                  $video->save();
        }
      
        $video->link= $request->link;
        $video->description= $request->description;
        $video->name= is_null($request->name) ? $video->name : $request->name;
        $video->protocole_id= $request->protocole_id;
        if($video->save())
         return redirect('admin/videos')->with('success','Video a été mise à jour avec succès');
        else
         return redirect('admin/videos')->with('fail',"Erreur lors de l'insertion");
    }
    public function delete($id)
    {   
        try {
            $video=Video::findOrFail($id);
        } catch (ModelNotFoundException $e) {
            return redirect('admin/videos')->with( 'danger', "Video n'existe pas." );
        }
        $video->delete();
        return redirect('admin/videos')->with( 'success', 'Video supprimé avec succès.' );  
    }
}
