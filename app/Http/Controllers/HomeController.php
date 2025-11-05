<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Database\Eloquent\Collection;
use App\Models\Blog;
use App\Models\Categorie;
use App\Models\Gamme;
use App\Models\Product;
use App\Models\Banner;
use App\Models\Setting;
use App\Models\Type;
use App\Models\Skintype;
use App\Models\Page;
use App\Models\Comment;
use App\Models\Pack;
class HomeController extends Controller
{
    
    public function index()
    {   
        $products=Product::where('id', '!=', 27)->where('bestSeller', 1)->where('hidden',0)->orderBy('id', 'DESC')->take(8)->get();
        $packs=Pack::where('bestSeller', 1)->where('hidden',0)->orderBy('id', 'DESC')->take(8)->get();
        $gammeToshow=Gamme::where('show',1)->first();
        //dd($gammeToshow);
        $mygammes=Product::where('gamme_id', $gammeToshow->id)->get();
        //dd($mygammes);
        return view('site.home.home')->with('gammeToshow', $gammeToshow)->with('mygammes', $mygammes)->with('products', $products)->with('packs', $packs);
    }
    public function ourHistory(){   
        $page=Page::where('id', 2)->first();
        return view('site.pages.page')->with('page',$page);
    }
    public function getPage($name) {
        $page=Page::where('model', 'LIKE', '%'.$name.'%')->first();
        if($page->id == 4)
        { return view('site.pages.club')->with('page',$page);}
        if($page->id ==5) 
        { return redirect('/protocole-célèbre');}
        else if($page->id == 9)
        {   
            $comments= Comment::where('hidden','!=',1)->get();
            return view('site.pages.avis')->with('page',$page)->with('comments',$comments);
        }
        else if($page->id == 8)
        {   
            return redirect('/faqs');
        }
        else {
         return view('site.pages.page')->with('page',$page);
        }
    }
    public function getBlogByName($name)
    {   
        $blog=Blog::where('titre', 'LIKE', '%'.$name.'%')->first();
        return view('site.blog.detail')->with('blog',$blog);
    }
    public function getGammeByName($name)
    {   
        $categorie=Categorie::where('model', 'LIKE', '%'.$name.'%')->orWhere('name', 'LIKE', '%'.$name.'%')->first();
        return view('site.home.gamme')->with('categorie', $categorie);
    }
    public function getProductsInGamme($cat, $gamme)
    {   
        //$gamme=Gamme::where('model', 'LIKE', $gamme)->orWhere('name', 'LIKE', '%'.$gamme.'%')->first();
         $gamme=Gamme::where('model', 'LIKE', $gamme)->first();
         if(isset($gamme)){
          $packs=Pack::where('hidden',0)->where('gamme_id',$gamme->id)->get();
          $products=Product::where('hidden',0)->where('gamme_id',$gamme->id)->get(); 
         //dd($products);
         }
         else{
            $packs = collect();
            $products = collect();
         }
        return view('site.home.gammeProduit')->with('gamme', $gamme)->with('packs', $packs)->with('products', $products);
    }
    public function getProduct($cat, $gamme, $product)
    {   
        //$gam=Gamme::where('model', 'LIKE', '%'.$gamme.'%')->orWhere('name', 'LIKE', '%'.$gamme.'%')->first();
        //$product=Product::where('model', 'LIKE', '%'.$product.'%')->orWhere('name', 'LIKE', '%'.$product.'%')->where('hidden',0)->first();
        $gam=Gamme::where('model', 'LIKE', $gamme)->first();
        $product=Product::where('model', 'LIKE', $product)->first();
        $products=Product::where('gamme_id',$gam->id)->where('id', '!=' , $product->id)->take(4)->get();
        return view('site.home.productDetail')->with('product', $product)->with('products', $products);
    }
    public function skinByName($name)
    {   
        $skin=Skintype::where('model', 'LIKE', '%'.$name.'%')->orWhere('name', 'LIKE', '%'.$name.'%')->first();
        return view('site.home.skin')->with('skin', $skin);
    }
    public function getPByskin($skin,$product)
    {   
        //$product=Product::where('model', 'LIKE', '%'.$product.'%')->orWhere('name', 'LIKE', '%'.$product.'%')->first();
        $product=Product::where('model', 'LIKE', $product)->first();
        $products=Product::whereNotNull('image')->where('id', '!=' , $product->id)->take(4)->get();
        return view('site.home.productDetail')->with('product', $product)->with('products', $products);
    }
    
    public function typeByName($name)
    {   
        $type=Type::where('model', 'LIKE', '%'.$name.'%')->orWhere('name', 'LIKE', '%'.$name.'%')->first();
        return view('site.home.type')->with('type', $type);
    }
    public function getPByType($type,$product)
    {   
       //$product=Product::where('model', 'LIKE', '%'.$product.'%')->orWhere('name', 'LIKE', '%'.$product.'%')->first();
        $product=Product::where('model', 'LIKE', $product)->first();
        $soin= Type::where('model', 'LIKE', $type)->first();
        //$soin= Type::where('model', 'LIKE', '%'.$type.'%')->orWhere('name', 'LIKE', '%'.$type.'%')->first();
        $products= $soin->products()->get();
        $c = collect();
        $x=0;
        foreach($products as $prod){ 
            if($x < 4 && $prod->id != $product->id && $product->hidden == 0){
                $c->add($prod);
                $x++;
            }
        }
        return view('site.home.productDetail')->with('product', $product)->with('products', $c);
    }
    public function packByname($name)
    {   
        $pack=Pack::where('model', 'LIKE', $name)->orWhere('name', 'LIKE', $name)->first();
        $packs=Pack::where('id', '!=', $pack->id)->where('hidden',0)->orderBy('id', 'DESC')->take(4)->get();
        return view('site.packs.packDetail')->with('pack', $pack)->with('packs', $packs);
    }
    public function listOfPacks()
    {  
        $pack=Type::where('isProduct',1)->first();
        $packs=Pack::where('hidden',0)->orderBy('id', 'DESC')->get();
        //dd($packs);
        return view('site.packs.listpacks')->with('pack', $pack)->with('packs', $packs);
    }

    public function bestseller($name)
    {   
        $product=Product::where('model', 'LIKE', $name)->first();
        $products=Product::where('id', '!=', 27)->where('bestSeller', 1)->where('hidden',0)->orderBy('id', 'DESC')->take(4)->get();
        return view('site.home.productDetail')->with('product', $product)->with('products', $products);
    }
    public function listbestseller()
    {   
        $products=Product::where('id', '!=', 27)->where('bestSeller', 1)->where('hidden',0)->orderBy('id', 'DESC')->get();
        return view('site.home.bestsellers')->with('products', $products);
    }
    //comments
    function create(Request $request){
        //Validate Inputs
        $request->validate([
            'name'=>'required',
            'email'=>'required|email',
            'content'=>'required',
        ]);
        $comment = new Comment();
        $comment->name = $request->name;
        $comment->email = $request->email;
        $comment->content = $request->content;
        $comment->hidden = 1;
        if( $comment->save()){
            return redirect()->back()->with('success','votre commentaire est enregister avec succés');
        }else{
            return redirect()->back()->with('fail','Something went wrong, failed to register');
        }
    }
    //webview
    public function articleOne()
    {   
        $blog=Blog::where('id',3)->first();
        return view('site.webview.article')->with('article',$blog);
    }
    public function articleTow()
    {   
        $blog=Blog::where('id',4)->first();
        return view('site.webview.article')->with('article',$blog);
    }
    public function articleThree()
    {   
        $blog=Blog::where('id',5)->first();
        return view('site.webview.article')->with('article',$blog);
    }
    public function articleFour()
    {   
        $blog=Blog::where('id',6)->first();
        return view('site.webview.article')->with('article',$blog);
    }
}
