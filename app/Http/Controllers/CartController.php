<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Http\Response;
use Illuminate\Support\Facades\Http;
use App\Models\Type;
use App\Models\Product;
use App\Models\Voucher;
use App\Models\Setting;
use App\Models\Panier;
use App\Models\Client;
use App\Models\Pack;
use Carbon\Carbon;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Session;


class CartController extends Controller
{
    public function cartList()
    {
        $cartItems = \Cart::getContent();
        // dd($cartItems);
        return view('site.checkouts.checkout', compact('cartItems'));
    }
    public function addToCartPackApi(Request $request)  {   
        $pack= Pack::where('id',$request->id)->first();
        if($pack->discount != null)
         {$price=$pack->discountPrice;}
        else
        { $price=$pack->price;}
        if (is_null($pack->image)){
            $pack->image ='images/empty-image-250X250.png';
        }
        if($request->qte == null){   
        \Cart::add([
            'id' => $pack->uuid,
            'name' => $pack->name,
            'price' => $price,
            'quantity' => 1,
            'attributes' => array(
                'image' => $pack->image,
                'color' => 'pack'
            )
        ]); 
        }
        else{   
        \Cart::add([
            'id' => $pack->uuid,
            'name' => $pack->name,
            'price' => $price,
            'quantity' => $request->qte,
            'attributes' => array(
                'image' => $pack->image,
                'color' => 'pack'
            )
        ]); 
        }
        $cartItems = \Cart::getContent();
        Session::put('cartItems', $cartItems);
        Session::put('total', \Cart::getTotal());
        Session::put('count',count($cartItems));
        return response()->json(['msg'=>'Le packe a été ajouté au panier avec succès',
        'cartItems'=>$cartItems,
        'cartQte'=>count($cartItems),
        'cartTotal'=>\Cart::getTotal()], 200);
    }

    public function addToCartApi(Request $request)
    {   
        $product= Product::where('id',$request->id)->first();
        if($product->discount != null)
         {$price=$product->discountPrice;}
        else
        { $price=$product->price;}
        if (is_null($product->image)){
          $product->image ='images/empty-image-250X250.png';
        }
        if($request->qte == null){   
        \Cart::add([
            'id' => $product->uuid,
            'name' => $product->name,
            'price' => $price,
            'quantity' => 1,
            'attributes' => array(
                'image' => $product->image,
                'color' => 'product'
            )
        ]); 
        }
        else{   
        \Cart::add([
            'id' => $product->uuid,
            'name' => $product->name,
            'price' => $price,
            'quantity' => $request->qte,
            'attributes' => array(
                'image' => $product->image,
                'color' => 'product'
            )
        ]); 
        }
        $cartItems = \Cart::getContent();
        Session::put('cartItems', $cartItems);
        Session::put('total', \Cart::getTotal());
        Session::put('count',count($cartItems));
        return response()->json(['msg'=>'Le produit a été ajouté au panier avec succès',
        'cartItems'=>$cartItems,
        'cartQte'=>count($cartItems),
        'cartTotal'=>\Cart::getTotal()], 200);
    }
    public function updateCartApi(Request $request){
        \Cart::update(
            $request->id,
            [
                'quantity' => [
                    'relative' => false,
                    'value' => $request->qte
                ],
            ]
        );
        $cartItems = \Cart::getContent();
        Session::put('cartItems', $cartItems);
        Session::put('total', \Cart::getTotal());
        Session::put('count',count($cartItems));
        return response()->json(['msg'=>'Le produit a été mise à jour avec succès',
        'cartItems'=>$cartItems,
        'cartQte'=>count($cartItems),
        'cartTotal'=>\Cart::getTotal()], 200);
    }
    public function  updateRemoveCartApi(Request $request){
        \Cart::update(
            $request->id,
            [
                'quantity' => [
                    'relative' => false,
                    'value' => $request->qte
                ],
            ]
        );
        $cartItems = \Cart::getContent();
        Session::put('cartItems', $cartItems);
        Session::put('total', \Cart::getTotal());
        Session::put('count',count($cartItems));
        return response()->json(['msg'=>'Le produit a été mise à jour avec succès',
        'cartItems'=>$cartItems,
        'cartQte'=>count($cartItems),
        'cartTotal'=>\Cart::getTotal()], 200);
    }
    public function removeCartApi(Request $request)
    {
        \Cart::remove($request->id);
        $cartItems = \Cart::getContent();
        Session::put('cartItems', $cartItems);
        Session::put('total', \Cart::getTotal());
        Session::put('count',count($cartItems));
        return response()->json(['msg'=>'Le produit a été supprimer avec succès',
        'cartItems'=>$cartItems,
        'cartQte'=>count($cartItems),
        'cartTotal'=>\Cart::getTotal()], 200);
    }

    public function addToCart(Request $request)
    {   
        $product= Product::where('id',$request->id)->first();
        if($product->discount != null)
        {$price=$product->discountPrice;}
        else
        {$price=$product->price;}
        \Cart::add([
            'id' => $request->id,
            'name' => $request->name,
            'price' => $price,
            'quantity' => $request->quantity,
            'attributes' => array(
                'image' => $request->image,
            )
        ]);
        session()->flash('success', 'Product is Added to Cart Successfully !');

        return redirect()->route('cart.list');
    }

    public function updateCart(Request $request)
    {
        \Cart::update(
            $request->id,
            [
                'quantity' => [
                    'relative' => false,
                    'value' => $request->quantity
                ],
            ]
        );

        session()->flash('success', 'Item Cart is Updated Successfully !');

        return redirect()->route('cart.list');
    }

    public function removeCart(Request $request)
    {
        \Cart::remove($request->id);
        session()->flash('success', 'Item Cart Remove Successfully !');

        return redirect()->route('cart.list');
    }

    public function clearAllCart()
    {
        \Cart::clear();

        session()->flash('success', 'All Item Cart Clear Successfully !');

        return redirect()->route('cart.list');
    }
    public function addvoucher(Request $request){
        $token = Session::get('accessToken');
        $settingsindex = Session::get('settingsindex');
        if(!isset($token) || $token == null)
        {  
           return redirect('/checkout')->with('error', 'vous devez se connecté');  
        }
        else if(!isset($settingsindex ) || $settingsindex  == null)
        {  
           return redirect('/checkout')->with('error', 'vous devez se connecté');  
        }
        else{
            $result = $this->addvouchersApi($request,$token,$settingsindex);
            $responseBody = json_decode($result->getBody());
            if($result->successful()){ 
                if(isset($responseBody->discount)){ 
                    Session::put('code', $request->code);
                    Session::put('tauxCode', $responseBody->discount->discount);
                    return redirect('/checkout')->with('success', 'votre code est appliquer');   
                }
                else{ 
                    $code = Session::get('code');
                    $tauxCode = Session::get('tauxCode');
                    if(isset($code))
                    Session::forget('code');
                    if(isset($tauxCode))
                    Session::forget('tauxCode');
                    return redirect('/checkout')->with('error', 'aucun coupon touvé avec ce code fournie');   
                }
            }
            else{
                return redirect('/checkout')->with('error', 'aucun coupon touvée avec ce code fournie');   
            }
        }
        
    }
    public function addvouchersApi(Request $request, $token, $settingsindex){
        if(isset($settingsindex) || $settingsindex  == null)
        {$settingsindex= 14;}
        $theUrl = config('app.guzzle_test_url').'/clients/getDiscountByCode';
        $response= Http::withHeaders([
            'Authorization' => 'Bearer ' . $token,   
            'agent' => 'Web',
            'settingsindex'=> $settingsindex,
            ])->post($theUrl, [
            'code'=>$request->code,
        ]);
        return $response;
    }
    public function goToCheckout(Request $request) {
        $client=new Client();
        $client->phone=$request->phone;
        $client->firstname=$request->firstname;
        $client->last_name=$request->last_name;
        $client->birthDate=$request->birthDate;
        $client->skintype=$request->skintype;
        $client->adress=$request->adress;
        $client->gouvernorat=$request->gouvernorat;
        $client->delegation=$request->delegation;
        $client->note=$request->note;
        $cartItems = \Cart::getContent();
        $result = $this->calculateAmount($request);
        $responseBody = json_decode($result->getBody());
        if($result->successful()){ 
            //dd($responseBody->orderAmount);
            $totalAmount =$responseBody->totalAmount;
            if($totalAmount > 0){
                if(isset($responseBody->discount) && $responseBody->discount != null && count( $responseBody->discount) > 0 )
                {
                  Session::put('discountVip', $totalAmount);
                }
                Session::put('orderAmount', $responseBody->orderAmount);
                Session::put('shippingCost', $responseBody->shippingCost);
                Session::put('totalAmount', $totalAmount);
                return view('site.checkouts.confirme', ['cartItems' => $cartItems,'client' => $client]);
            }
        }
        else{
            return redirect('/checkout')->with('error',"Quelque chose s'est mal passé, échec de l'enregistrement");
        }
    }
    public function calculateAmount(Request $request) {
        
        $cartItems = \Cart::getContent();
        $datas = array();
        $packs=array();
        $value = Session::get('newCard', false);
        $code = Session::get('code', null);
        if(!isset($code) || $code == null)
        { $code =null;
        }
        if(!isset($value) || $value == null)
        { $value =false;}
        foreach($cartItems as $item){
            if($item->id != "770b026d485f76f2dccef1cbbbb"){
                if($item->attributes->color == 'product'){
                 $product = new Product();
                 $product->_id=$item->id;
                 $product->price=$item->price;
                 $panier = new Panier();
                 $panier->product=$product;
                 $panier->quantity=$item->quantity;
                 array_push($datas,$panier);
                }
                else {
                  $pack = new Pack();
                  $pack->_id=$item->id;
                  $pack->price=$item->price;
                  $panier = new Panier();
                  $panier->pack=$pack;
                  $panier->quantity=$item->quantity;
                  array_push($packs,$panier);
                }
            }
        }
        $theUrl = config('app.guzzle_test_url').'/clients/calculateAmounts';
        $response= Http::post($theUrl, [
            'products'=> $datas,
            'packs'=> $packs,
            'bonus'=> 0,
            'newCard'=> $value,
            'renewCard'=> false,
            'newCardForSponsee'=> false,
            'phone'=> $request->phone,
            'code'=> $code,
        ]);
        return $response;
    }
    public function createOrder(Request $request) {
        $result = $this->createOrderApi($request);
        $responseBody = json_decode($result->getBody());
        if($result->successful()){ 
            \Cart::clear();
             $cartItems = \Cart::getContent();
            Session::put('cartItems', $cartItems);
            Session::put('total', \Cart::getTotal());
            Session::put('count',count($cartItems));
            Session::forget('totalAmount');
            Session::forget('orderAmount');
            Session::forget('shippingCost');
            $code=Session::get('code',null);
            if(isset($code))
            Session::forget('code');
            $tauxCode=Session::get('tauxCode',null);
            if(isset($tauxCode))
            Session::forget('tauxCode');
            $discountVip=Session::get('discountVip',null);
            if(isset($discountVip))
            Session::forget('discountVip');
            return view('site.checkouts.shippingconfirme')->with('success',"Votre commande est bien enregistrée, Nous vous contacterons pour avoir votre confirmation et procéder à la préparation de votre commande.");
        }
        else{
            return redirect('/checkout')->with('error',"Echec de l'enregistrement, Quelque chose s'est mal passé lors de l'enregistrement de votre commande esseyer plus tard");
        }
    }
    public function createOrderApi($request) {
        $cartItems = \Cart::getContent();
        $datas = array();
        $packs=array();
        $samples=array();
        $freebies=array();
        $gifts=array();
        $value = Session::get('newCard', false);
        if(!isset($value) || $value == null)
        { $value =false;}
        $code = Session::get('code', false);
        if(!isset($code) || $code == null)
        { $code =null;
        }
        foreach($cartItems as $item){
            if($item->id != "770b026d485f76f2dccef1cbbbb"){
                if($item->attributes->color == 'product'){
                 $product = new Product();
                 $product->_id=$item->id;
                 $product->price=$item->price;
                 $panier = new Panier();
                 $panier->product=$product;
                 $panier->quantity=$item->quantity;
                 array_push($datas,$panier);
                }
                else {
                  $pack = new Pack();
                  $pack->_id=$item->id;
                  $pack->price=$item->price;
                  $panier = new Panier();
                  $panier->pack=$pack;
                  $panier->quantity=$item->quantity;
                  array_push($packs,$panier);
                }
            }
        }
        $theUrl = config('app.guzzle_test_url').'/clients/orders';
        $response= Http::withHeaders([
            'agent' => 'Web',
            ])->post($theUrl, [
            'firstName'=>$request->firstname,
            'lastName'=> $request->last_name,
            'birthDate'=> $request->birthDate,
            'skinTypes'=> [$request->skintype],
            'shippingGovernorate'=>$request->gouvernorat,
            'shippingDelegation'=> $request->delegation,
            'shippingAddress'=> $request->adress,
            'note'=> $request->note,
            'products'=> $datas,
            'packs'=> $packs,
            'samples'=>$samples,
            'freebies'=>$freebies,
            'gifts'=> $gifts,
            'bonus'=> 0,
            'newCard'=> $value,
            'renewCard'=> false,
            'newCardForSponsee'=> false,
            'phone'=> $request->phone,
            'code' => $code
        ]);
        return $response;
    }
    public function vipdemande(Request $request) {
        $newcard=true;
        Session::put('newCard', $newcard);
        return response()->json("demande enregistré avec succés", 200);
    }
}
