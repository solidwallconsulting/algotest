<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Support\Collection;
use Illuminate\Http\Request;
use App\Models\Blog;
use App\Models\Categorie;
use App\Models\Gamme;
use App\Models\Product;
use App\Models\Banner;
use App\Models\Image;
use App\Models\Setting;
use App\Models\Type;
use App\Models\Skintype;
use App\Models\Page;
use App\Models\Pack;
use App\Models\Phone;
use App\Models\Menu;

class ApiController extends Controller
{
    public function bestseller(Request $request)
    {   
        $banner=Image::where('id',1)->first();
        $privilege=Image::where('id',2)->first();
        $image="https://algovita.tn" . "/" . $banner->path;
        $image2="https://algovita.tn" . "/" . $privilege->path;
      
        $products=Product::where('id', '!=', 27)->where('bestSeller', 1)->where('hidden','!=', 1)->orderBy('id', 'DESC')->take(8)->get();
        foreach( $products as $product){  
            $categorie= Categorie::where('id',$product->categorie_id)->first();
            if($categorie != Null)
            { $product->categorieName= $categorie->name;
            }
            else
            {
                $product->categorieName=null;
            }
            $gamme=Gamme::where('id',$product->gamme_id)->first();
            if($gamme != Null)
            { $product->gammeName= $gamme->name;}
            else
            {$product->gammeName=null;}
            $type=Type::where('id',$product->type_id)->first();
            if($type != Null)
            { 
                $product->typeName= $type->name;
            }
            else
            {
             $product->typeName=null;
            }
        }
        return response()->json(['banner'=>$image,'privilege'=>$image2,'products'=>$products],200);
    }
  public function vip(Request $request)
    {   
       
        $privilege=Image::where('id',2)->first();
        $image2="https://algovita.tn" . "/" . $privilege->path;
        $video=Image::where('id',3)->first();
        $videoLink=$video->path;
        $product=Product::where('id', 27)->first();
        
        return response()->json(['privilege'=>$image2,'videoLink'=>$videoLink,'product'=>$product],200);
    }
    public function categories(Request $request)
    {    
        $cats=Categorie::where('hidden','!=', 1)->orderBy('id', 'desc')->get();
        return response()->json(['categories'=>$cats],200);
    }
    public function types(Request $request)
    {    
        $types=Type::orderBy('trie')->get();
        return response()->json(['types'=>$types],200);
    }
    public function gammes(Request $request)
    {    
        $cat=Categorie::where('id',$request->categorieId)->first();
        $gammes = Gamme::where('categorie_id',$request->categorieId)->where('hidden','!=', 1)->get();
        foreach($gammes as $gamme){   
            $categorie= Categorie::where('id',$gamme->categorie_id)->first();
            if($categorie != Null)
            { $gamme->categorieName= $categorie->name;
            }
            else
            {
                $gamme->categorieName=null;
            }
        }
        return response()->json(['cat'=>$cat,'gammes'=>$gammes],200);
    }
    public function produitByGamme(Request $request)
    {    
        $gamme=Gamme::where('id',$request->gammeId)->first();
        if(isset($gamme)){
            $products=Product::where('gamme_id',$request->gammeId)->where('hidden',0)->orderBy('id', 'DESC')->get();
            if($products->count()>0){
            foreach( $products as $product){  
               $categorie= Categorie::where('id',$product->categorie_id)->first();
               if(isset($categorie))
               { 
                $product->categorieName= $categorie->name;
               }
               else
               {
                $product->categorieName=null;
               }
               $product->gammeName= $gamme->name;
               $type=$product->types()->first();
               if(isset($type))
               { 
                $product->typeName= $type->name;
               }
               else
               {
                $product->typeName=null;
               }
            }
            }
            $packs=Pack::where('hidden',0)->where('gamme_id',$request->gammeId)->orderBy('id', 'DESC')->get(); 
            if($packs->count()>0){ 
                foreach($packs as $pack){
                 $pack->gammeName= $gamme->name;
                }
            }
        }
        return response()->json(['products'=>$products,'packs'=>$packs],200);
    }
    public function produitByType(Request $request)
    {  
        $type= Type::where('id',$request->typeId)->first();
        if($type != null){
            $allproducts=$type->products()->get();
            $products = collect();
            foreach( $allproducts as $product){
                if($product->hidden != 1){
                    $categorie= Categorie::where('id',$product->categorie_id)->first();
                    if($categorie != Null)
                      { 
                        $product->categorieName= $categorie->name;
                      }
                    else{
                        $product->categorieName=null;
                    }
                    $gamme=Gamme::where('id',$product->gamme_id)->first();
                    if($gamme != Null)
                    { $product->gammeName= $gamme->name;}
                    else
                    {$product->gammeName=null;}
                    $product->typeName= $type->name;
                    $product->type_id= $type->id;
                    $products->add($product);
                }
            }
        }
        return response()->json(['products'=>$products],200);
    }
    public function produitDetail(Request $request)
    {    
        $product=Product::where('id',$request->id)->first();
        if(isset($product)){  
            $categorie= Categorie::where('id',$product->categorie_id)->first();
            if($categorie != Null)
            { $product->categorieName= $categorie->name;
            }
            else
            {
                $product->categorieName=null;
            }
            $gamme=Gamme::where('id',$product->gamme_id)->first();
            if($gamme != Null)
            { $product->gammeName= $gamme->name;}
            else
            {$product->gammeName=null;}
            $type=$product->types()->first();
            if($type != Null)
            { 
                $product->typeName= $type->name;
            }
            else
            {
             $product->typeName=null;
            }
        }
        return response()->json($product,200);
    }
     public function listProduct(Request $request)
    {   
        $products=Product::whereNotIn('id', [25,211,207])->where(function($query){
                   $query->where('hidden','!=', 1)
                    ->whereNotNull('image');
                    })->get();
        foreach( $products as $product){  
            $categorie= Categorie::where('id',$product->categorie_id)->first();
            if($categorie != Null)
            { $product->categorieName= $categorie->name;
            }
            else
            {
                $product->categorieName=null;
            }
            $gamme=Gamme::where('id',$product->gamme_id)->first();
            if($gamme != Null)
            { $product->gammeName= $gamme->name;}
            else
            {$product->gammeName=null;}
            $type=Type::where('id',$product->type_id)->first();
            if($type != Null)
            { 
                $product->typeName= $type->name;
            }
            else
            {
             $product->typeName=null;
            }
        }
        return response()->json(['products'=>$products],200);
    }
   public function listPack(Request $request)
    {  
        $packs=Pack::where('hidden','!=', 1)->orderBy('id', 'desc')->get();
        if($packs->count()>0){ 
           foreach($packs as $pack){
             $gamme=$pack->gamme()->first();
             if(isset($gamme)){
             $pack->gammeName= $gamme->name;}
             else{
             $pack->gammeName=null; }
           }
        }
        return response()->json(['packs'=>$packs],200);
    }
    public function packDetail(Request $request)
    {    
        $pack=Pack::where('id',$request->id)->first();
        $gamme=$pack->gamme()->first();
        if(isset($gamme)){
          $pack->gammeName= $gamme->name;}
        else{
          $pack->gammeName=null; 
        }
        if(isset($pack)){  
            $products=$pack->products()->get();
            if($products != Null)
            { 
             $pack->products= $products;
            }
            else
            {
             $pack->products=null;
            }
        }
        return response()->json($pack,200);
    }
  
    public function calls(Request $request){ 
        $calls =Phone::all();
     return response()->json($calls,200);
    }
    public function menus(Request $request){ 
     $menus=Menu::all();    
     return response()->json($menus,200);
    }
   public function shoppingCard(Request $request){ 
     $idsproducts=$request->products;
     $idspacks=$request->packs;
     $products = collect();
     $packs = collect();
     if(isset($idsproducts)){
       if(count($idsproducts)>0){
         foreach($idsproducts as $id){
           $product= Product::where('uuid',$id)->first();
           if(isset($product))
           {
             $products->push($product);
           }
         }
         $products->all();
       }
     }
     if(isset($idspacks)){
       if(count($idspacks)>0){
         foreach($idspacks as $idp){
           $pack= Pack::where('uuid',$idp)->first();
           if(isset($pack))
           {
             $packs->push($pack);
           }
         }
         $packs->all();
       }
     }
     return response()->json(['products'=>$products,'packs'=>$packs],200);
    }
  public function freebies(Request $request){ 
     $product=null;    
     return response()->json($product,200);
  }
}
