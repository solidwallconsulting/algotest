<?php

namespace App\Http\Controllers\User;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Session;
use App\Models\User;
use App\Models\Client;
use Carbon\Carbon;

class UserController extends Controller
{
    
    function logout(Request $request){
        Session::forget('client');
        return redirect('/');
    }
    function myProfile(){
        $client = Session::get('client');
        if(!isset($client) || $client == null)
        {  return redirect('/user/pre-login'); 
        }else{
          return view('site.compte.profile');
        }
    }
    function recoverApi(Request $request){    
        $result = $this->checkClientRecover($request);
        $responseBody = json_decode($result->getBody());
        if($result->successful()){ 
           $msg= $responseBody->message;
           if($msg == "Mot de passe envoyé par SMS")
              return redirect('/user/login')->with('success',$msg)->with('tel',$request->phone);
           else 
              return redirect('/user/register')->with('error',$msg);
        }
        else{
            return redirect()->back()->with('error',"Quelque chose s'est mal passé, échec de l'enregistrement");
        }
    }
    public function checkClientRecover($request) {
        $theUrl = config('app.guzzle_test_url').'/clients/forgotPassword';
        $response= Http::withHeaders([ 
            'agent' => 'Web'
            ])->post($theUrl, [
            'phone'=> $request->phone,
            'agent'=>"Web",
        ]);
        return $response;
    }
    function preLoginApi(Request $request){    
        $result = $this->preLogin($request);
        $responseBody = json_decode($result->getBody());
        if($result->successful()){ 
           $msg= $responseBody->message;
           if($msg == "Ce numero existe")
              return redirect('/user/login')->with('success',$msg)->with('tel',$request->phone);
           else if($msg =="Ce numero n'existe pas")
              return redirect('/user/register');
        }
        else{
            return redirect()->back()->with('error',"Quelque chose s'est mal passé, échec de l'enregistrement");
        }
    }
    public function preLogin($request) {
        $theUrl = config('app.guzzle_test_url').'/clients/preSignup';
        $response= Http::withHeaders([ 
            'agent' => 'Web'
            ])->post($theUrl, [
            'phone'=> $request->phone,
            'agent'=>"Web",
        ]);
        return $response;
    }

    function loginApi(Request $request){
        $result = $this->checkClient($request);
        $responseBody = json_decode($result->getBody());
        if($result->successful()){ 
            $client=new Client();
            $client->_id=$responseBody->user->_id;
            $client->phone=$responseBody->user->phone;
            $client->firstname=$responseBody->user->firstName;
            $client->last_name=$responseBody->user->lastName;
            $client->birthDate=$responseBody->user->birthDate;
            $client->skintype=$responseBody->user->skinTypes;
            $client->adress=$responseBody->user->address;
            $client->gouvernorat=$responseBody->user->governorate;
            $client->city=$responseBody->user->city;
            if(isset($responseBody->user->notes)){
              $client->note=$responseBody->user->notes;
            }
            Session::put('client',$client->toArray());
            Session::put('accessToken',$responseBody->access_token);
            Session::put('settingsindex',$responseBody->settings->index);
            return redirect('/user/profile')->with('success',"Bienvenue"." ".$client->firstname.' '.$client->last_name);
        }
        else{
            return redirect()->back()->with('error',"Quelque chose s'est mal passé, échec de l'enregistrement");
        }
    }
    public function checkClient($request) {
        $packs=array();
        $theUrl = config('app.guzzle_test_url').'/clients/signin';
        $response= Http::withHeaders([ 
            'agent' => 'Web'
            ])->post($theUrl, [
            'phone'=> $request->phone,
            'password'=> $request->password
        ]);
        return $response;
    }
    public function createApi(Request $request){
        //Validate Inputs
        $result = $this->createClient($request);
        $responseBody = json_decode($result->getBody());
        if($result->successful()){ 
            $client=new Client();
            $client->_id=$responseBody->_id;
            $client->phone=$responseBody->phone;
            $client->firstname=$responseBody->firstName;
            $client->last_name=$responseBody->lastName;
            $client->birthDate=$responseBody->birthDate;
            $client->skintype=$responseBody->skinTypes;
            $client->adress=$responseBody->address;
            $client->gouvernorat=$responseBody->governorate;
            $client->city=$responseBody->city;
            if(isset($responseBody->user->notes)){
                $client->note=$responseBody->user->notes;
            }
            Session::put('client',$client->toArray());
            return redirect('/user/profile')->with('success',"Votre compte a été créé avec succès");
        }
        else{
           if($result->clientError()){ 
              return redirect('/user/login')->with('error',"Client existe déjà");
           }
           if($result->serverError()){ 
              return redirect()->back()->with('error',"Quelque chose s'est mal passé, échec de l'enregistrement");
           }
           else{
             return redirect()->back()->with('error',"Quelque chose s'est mal passé, échec de l'enregistrement");
           }
        }
    }
    public function createClient($request) {
        $packs=array();
        $theUrl = config('app.guzzle_test_url').'/clients/signup';
        $response= Http::withHeaders([ 
            'agent' => 'Web'
            ])->post($theUrl, [
            'firstName'=>$request->firstname,
            'lastName'=> $request->last_name,
            'phone'=> $request->phone,
            'birthDate'=> $request->birthDate,
            'governorate'=>$request->gouvernorat ,
            'city'=> $request->delegation,
            'address'=> $request->adress,
            'skinTypes'=> [$request->skintype],
            'note'=> "",
            'sponsor'=> $packs
        ]);
        return $response;
    }

    public function getOrderClient($token, $settingsindex) {
        $theUrl = config('app.guzzle_test_url').'/clients/getClientHistory';
        $response= Http::withHeaders([
            'Authorization' => 'Bearer ' . $token,   
            'agent' => 'Web',
            'settingsindex'=> $settingsindex,
            ])->post($theUrl);
        return $response;
    }
    public function getIndex() {
        $theUrl = config('app.guzzle_test_url').'/clients/getSettings';
        $response= Http::post($theUrl);
        $responseBody = json_decode($response->getBody());
        if($response->successful()){
            if(isset($responseBody->index)){ 
                Session::put('settingsindex',$responseBody->index);
                return $responseBody->index;
            }
        }
        else{
         return redirect('/checkout')->with('error', 'vous devez se connecté');
        }
    }
    public function orders(){

        $orderStatuses = collect([
            ["id"=> 1,"name"=> 'En cours de préparation',"shortName"=> 'ECP',"color"=> "#263238"],
            ["id"=> 2,"name"=> 'En cours de livraison',"shortName"=> 'ECL',"color"=> "#263238"],
            ["id"=> 3,"name"=> 'Livrée et payée',"shortName"=> 'LEP',"color"=> "#00A36C"],
            ["id"=> 4, "name"=> 'Annulée', "shortName"=> 'ANN', "color"=> "#FFA500"],
            ["id"=> 5, "name"=> 'Retournée', "shortName"=> 'RTR', "color"=> "#FF0000"],
            ["id"=> 6, "name"=> 'En attente', "shortName"=> 'ATT', "color"=> "#FFFF00"]
        ]);
        $token = Session::get('accessToken');
        $settingsindex = Session::get('settingsindex');
        if(!isset($token) || $token == null)
        {  
           return redirect('/user/pre-login')->with('error', 'vous devez se connecté');  
        }
        else if(!isset($settingsindex ) || $settingsindex  == null)
        {  
           
            $settingsindex= $this->getIndex();
        
        }
        else{
            $result = $this->getOrderClient($token,$settingsindex);
            $responseBody = json_decode($result->getBody());
            if($result->successful()){ 
                if(isset($responseBody->orders)){ 
                    $orders=collect($responseBody->orders);
                   //dd($orders);
                    return view('site.compte.order',["orders"=>$orders]);
                }
            }
            else{
                return redirect('/user/profile')->with('error', "une erreur c'est produit esseyer plus tard");   
            }
        }
    }
}
