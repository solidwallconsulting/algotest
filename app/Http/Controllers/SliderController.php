<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Illuminate\Support\Collection;
use Illuminate\Support\Carbon;
use App\Models\Banner;
use App\Models\Slider;
use App\Models\Comment;
use Hash;
use Validator;
use Auth;

class SliderController extends Controller
{
    function create(Request $request){
       
        $request->validate([
            //'subtitle',
            'titre' => 'required|string',
		    //description'=> 'required',
		    //'link',
		    'type'=> 'required',
           // 'image',
           // 'video',
        ],[
            'titre.required' => 'le champs titre est obligatoir',
            'titre.string' => 'le champs titre doit contenire seulement des lettres',
            //'description.required' => 'le champs description est obligatoir',
            //'type.required' => 'le champs type est obligatoir',
            'type.required' => 'le champs type est obligatoir',
        ]);      
        $slider= new Slider();
        if ($request->hasFile('image')) {
            $imagefile = $request->file('image');
            $allowedMimeTypes = ['image/jpeg','image/jpg','image/png'];
            $contentType = $imagefile->getClientMimeType();
            if(! in_array($contentType, $allowedMimeTypes) ){
                redirect('admin/sliders')->with('danger',"Le fichier choisi n'est pas une image");
            }
            else{
                $name = date('YmdHis') . "." .$request->file('image')->getClientOriginalExtension();
                $path = $request->file('image')->move('public/images',$name); 
                $slider->image="public/".$path;
                $slider->type="image";
            }     
        }
        else if ($request->hasFile('video')) {
            $file = $request->file('video');
            $allowedMimeTypes = ['video/mp4'];
            $contentType = $file->getClientMimeType();
            if(! in_array($contentType, $allowedMimeTypes) ){
                redirect('admin/sliders')->with('danger',"Le fichier choisi n'est pas un vidéo mp4");
            }
            else{
                $name = date('YmdHis') . "." .$request->file('video')->getClientOriginalExtension();
                $path = $request->file('video')->move('public/images',$name); 
                $slider->video="public/".$path;
                $slider->type="video";
            }  
        }
        $slider->titre= $request->titre;
       
        $slider->link= $request->link;
        if($slider->save())
         return redirect('admin/sliders')->with('success','Banniére a été ajouter avec succès');
        else
         return redirect('admin/sliders')->with('fail',"Erreur lors de l'insertion");
    }
    
    function sliders(){
        $sliders=Slider::orderBy('id', 'DESC')->paginate(10);
        return view('dashboard.admin.slider.sliders', ['sliders' => $sliders]);   
    }
   
    function editblade($id, Request $request){
        $slider=Slider::where('id', $id)->first();
        return view('dashboard.admin.slider.sliderEdit', ['slider' => $slider]);
        
    }
    
    function update($id, Request $request){
       
        $request->validate([
            //'subtitle',
            'titre' => 'required|string',
		    //'description'=> 'required',
		    //'link',
		    'type'=> 'required',
           // 'image',
           // 'video',
        ],[
            'titre.required' => 'le champs titre est obligatoir',
            'titre.string' => 'le champs titre doit contenire seulement des lettres',
            //'description.required' => 'le champs description est obligatoir',
            'type.required' => 'le champs type est obligatoir',
            'order.required' => 'le champs order est obligatoir',
        ]);      
        $slider=Slider::where('id', $id)->first();
        if($request->type =="image"){
            if ($request->image) {
                $imagefile = $request->file('image');
                $allowedMimeTypes = ['image/jpeg','image/jpg','image/png'];
                $contentType = $imagefile->getClientMimeType();
                if(! in_array($contentType, $allowedMimeTypes) ){
                  redirect('admin/sliders')->with('danger',"Le fichier choisi n'est pas une image");
                }
               
                  $name = date('YmdHis') . "." .$request->file('image')->getClientOriginalExtension();
                  $path = $request->file('image')->move('images',$name); 
                  $slider->image=$path;
                  $slider->type="image";
                  $slider->video=NULL;
                  $slider->save();
                    
            }
            else{
              $slider->image=$slider->image;
              $slider->type="image"; 
              $slider->save();
            }
        }
        else{
            if ($request->video) {
              $file = $request->file('video');
              $allowedMimeTypes = ['video/mp4'];
              $contentType = $file->getClientMimeType();
              if(! in_array($contentType, $allowedMimeTypes) ){
                redirect('admin/sliders')->with('danger',"Le fichier choisi n'est pas un vidéo mp4");
               }
              
                $name = date('YmdHis') . "." .$request->file('video')->getClientOriginalExtension();
                $path = $request->file('video')->move('images',$name); 
                $slider->video=$path;
                $slider->type="video";
                $slider->image=NULL;
                $slider->save();
                
            }
            else{
                $slider->video=$slider->video;
                $slider->type="video"; 
                $slider->save();
            }
        }
        
        
        
        if($request->link == NULL){
          $slider->link= null;
        }
        else {
          $slider->link= $request->link;
        }
        
        $slider->titre= is_null($request->titre) ? $slider->titre : $request->titre;
        if($slider->save())
         return redirect('admin/sliders')->with('success','Banniére a été mise à jour avec succès');
        else
         return redirect('admin/sliders')->with('fail',"Erreur lors de l'insertion");
    }
    

    public function delete($id)
    {   
        try {
            $slider=Slider::findOrFail($id);
        } catch (ModelNotFoundException $e) {
            return redirect( 'admin/sliders' )->with( 'danger', "Bannière n'existe pas." );
        }
        $slider->delete();
        return redirect( 'admin/sliders' )->with( 'success', 'Bannière supprimé avec succès.' );  
    }
        
    function banners(){
        $sliders=Banner::orderBy('id', 'DESC')->paginate(10);
        return view('dashboard.admin.slider.banner', ['sliders' => $sliders]);   
    }
   
    function editbladeB($id, Request $request){
        $banner=Banner::where('id', $id)->first();
        return view('dashboard.admin.slider.sliderCover', ['banner' => $banner]);
        
    }
    
    function updateB($id, Request $request){
       
        $request->validate([
            //'subtitle',
            'titre' => 'required|string',
		    'description'=> 'required',
		    //'link',
		    //'type'=> 'required',
           // 'image',
           // 'video',
            
        ],[
            'titre.required' => 'le champs titre est obligatoir',
            'titre.string' => 'le champs titre doit contenire seulement des lettres',
            'description.required' => 'le champs description est obligatoir',
            //'type.required' => 'le champs type est obligatoir',
           
        ]); 
        
        $slider=Banner::where('id', $id)->first();
            if ($request->image != NULL) {
               
                $imagefile = $request->file('image');
                $allowedMimeTypes = ['image/jpeg','image/jpg','image/png'];
                $contentType = $imagefile->getClientMimeType();
                if(! in_array($contentType, $allowedMimeTypes) ){
                  redirect('admin/banners')->with('danger',"Le fichier choisi n'est pas une image");
                 }
                  $name = date('YmdHis') . "." .$request->file('image')->getClientOriginalExtension();
                  $path = $request->file('image')->move('images',$name); 
                  $slider->image=$path;
                  $slider->save();  
            }
            else{
              $slider->image=$slider->image;
              $slider->save();
            }
       
        if($request->description == NULL){
          $slider->description= null;
        }
        else {
          $slider->description= $request->description;
        }
        $slider->btntext= is_null($request->btntext) ? $slider->btntext : $request->btntext;
        $slider->titre= is_null($request->titre) ? $slider->titre : $request->titre;
        $slider->link= is_null($request->link) ? $slider->link : $request->link;
       
        if($slider->save())
         return redirect('admin/banners')->with('success','Banniére a été mise à jour avec succès');
        else
         return redirect('admin/bannerrs')->with('fail',"Erreur lors de l'insertion");
    }


}



