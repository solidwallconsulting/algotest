<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\URL;
use App\Models\Admin;
use App\Models\Image;
use App\Models\Product;
use App\Models\Blog;
use App\Models\Categorie;
use App\Models\Gamme;
use App\Models\Setting;
use App\Models\Menu;
use App\Models\Phone;


class AdminController extends Controller
{
    function check(Request $request){
         //Validate Inputs
         $request->validate([
            'email'=>'required|email|exists:admins,email',
            'password'=>'required|min:5|max:30'
         ],[
             'email.exists'=>'This email is not exists in admins table'
         ]);

         $creds = $request->only('email','password');

         if( Auth::guard('admin')->attempt($creds) ){
             return redirect()->route('admin.home');
         }else{
             return redirect()->route('admin.login')->with('fail','Incorrect credentials');
         }
    }

    function logout(){
        Auth::guard('admin')->logout();
        return redirect()->route('admin.login');
    }

    function home(){
       $image=Image::where('id',1)->first();
       $products=Product::all();
       $articles=Blog::all();
       $categories=Categorie::all();
       $gammes=Gamme::all();
       $bloges=Blog::whereIn('id', [3,4,5,6])->orderBy('id', 'desc')->paginate(8);
       $menus=Menu::all();
       $phones=Phone::all();
       /*$menus = collect([
            ["id"=> 1,"name"=> 'Nos Produits',"image"=> 'https://algovita.tn/bg_box2.jpeg',"is_types"=>true,"is_gammes"=>false, "is_packs"=>false],
            ["id"=> 2,"name"=> 'Nos Gammes',"image"=> 'https://algovita.tn/solaire.jpeg',"is_types"=>false,"is_gammes"=>true, "is_packs"=>false],
            ["id"=> 3,"name"=> 'Nos Packs',"image"=> 'https://algovita.tn/images/20230303162613.jpg',"is_types"=>false,"is_gammes"=>false, "is_packs"=>true],
        ]);*/
       return view('dashboard.admin.dash')->with(['phones'=>$phones,'menus'=>$menus,'image'=>$image,'categories'=>$categories,'gammes'=>$gammes,'produits'=>$products,'bloges'=>$bloges,'articles'=>$articles]);

    }
    function profile(Request $request){
        $user=Auth::guard('admin')->user();
        $user->update($request->all());
        return redirect()->back()->with('success','vos information est mis à jour avec succès');
    }
    public function changepwd(Request $request)
    {
      $request->validate([
        'oldpwd' => 'required',
        'newpwd' => 'required|min:5|max:30',
        'confirme' => 'required|min:5|max:30|same:newpwd'
      ],[
      'newpwd.required' => 'le champs nouveau mot de passe est obligatoir',
      'oldpwd.required' => 'le champs ancien mot de passe est obligatoir',
      'confirme.required' => 'le champs confirme mot de passe est obligatoir',
      ]); 
     if ($user=Auth::guard('admin')->user()){
        if (Hash::check($request->oldpwd, $user->password)) {
            $user->password= Hash::make($request->newpwd);
             $user->save();
            return redirect( '/admin/setting' )->with('success','mot de passe changer avec succes' );
        } else {
           return redirect( '/admin/setting' )->with('danger','mot de passe incorrect' );
        }
      } else {
        return redirect( '/admin/setting' )->with('danger',"utilisateur n'existe pas" );
      }
    }
    function products(){
        $products=Product::all();
        return view('dashboard.admin.products.index')->with(['produits'=>$products]);
 
     }
     function gammes(){
        $cats=Categorie::all();
        return view('dashboard.admin.cats.cats')->with(['cats'=>$cats]);
     }
     function updateinfo(Request $request){
        $info=Setting::where('id',1)->first();
        $info->update($request->all());
        $isSuccess=$this->updateSpecialprice($request->percentage_vip);
        if($isSuccess)
        return redirect('/admin/info')->with('success','Information mise à jour avec succes' );
        else 
        return redirect('/admin/info')->with('error','erreur lors du mise ajour des prix spéciale' );

     }
     function getinfo(){
        $info=Setting::where('id',1)->first();
        return view('dashboard.admin.info.edit')->with(['info'=>$info]);
     }
    function updateSpecialprice($percentage){
      $datas= product::all();
      foreach($datas  as $data){
          $data->specialPrice=$data->price - ($data->price * $percentage /100);
          $data->save();
      }
      return true;                  
    }
    function image(Request $request){
       try {
           $image=Image::where('id',1)->first();
          if ($request->file('image') != null) {
            $name = date('YmdHis') . "." .$request->file('image')->getClientOriginalExtension();
            $path = $request->file('image')->move('images',$name); 
          }
          $image->path=$path;
          $image->save();
          return redirect()->back()->with('success','banniére est mise à jour avec succes');
        } catch (\Throwable $th) {
         return redirect()->back()->with('fail','Erreur lors de la creation');
        }
    }
    function menuUpdateImg($id, Request $request){
      try {
        $menu=Menu::where('id',$id)->first();
        if ($request->file('image') != null) {
         $name = date('YmdHis') . "." .$request->file('image')->getClientOriginalExtension();
         $path = $request->file('image')->move('images',$name); 
        }
        $menu->image= URL::to('/') . '/' . $path;
        $menu->save();
        return redirect()->back()->with('success','Image est mise à jour avec succes');
      } catch (\Throwable $th) {
        return redirect()->back()->with('fail','Erreur lors de la creation');
      }
    }
    public function updatePhone(Request $request){ 
      //Validate Inputs
      $request->validate([
         'addphoneInputFields'=>'required',
      ],[
      ]);
      $number = count($request->addphoneInputFields);
         if($number > 0 ){
          $phones = Phone::all();
          foreach ($phones as $phone) {
            $phone->delete();
          }
          foreach ($request->addphoneInputFields as $key => $value) {
             Phone::create([
            'num' => $value['num'],
            ]);
          }            
          return redirect()->back()->with('success','Modification effectuée avec succès')->with('key', 3);
          } 
     return redirect()->back()->with('fail', "une error c'est produit lors de l'enregistrement" );
 }

}
