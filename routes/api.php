<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\CartController;
use App\Http\Controllers\Admin\ApiController;
/*
|--------------------------------------------------------------------------
| API Routes
|--------------------------------------------------------------------------
|
| Here is where you can register API routes for your application. These
| routes are loaded by the RouteServiceProvider within a group which
| is assigned the "api" middleware group. Enjoy building your API!
|
*/
Route::post('/cart/add/pack',[CartController::class,'addToCartPackApi'])->name('addToCartPack');
Route::post('/cart/add',[CartController::class,'addToCartApi'])->name('addToCart');
//
Route::get('/bestseller',[ApiController::class,'bestseller']);
Route::get('/vip',[ApiController::class,'vip']);
Route::get('/categories',[ApiController::class,'categories']);
Route::get('/types',[ApiController::class,'types']);
Route::post('/gammes',[ApiController::class,'gammes']);
Route::post('/produit-by-gamme',[ApiController::class,'produitByGamme']);
Route::post('/produit-by-Type',[ApiController::class,'produitByType']);
Route::post('/produit-detail',[ApiController::class,'produitDetail']);
Route::get('/products',[ApiController::class,'listProduct']);

Route::post('/pack-detail',[ApiController::class,'packDetail']);
Route::get('/packs',[ApiController::class,'listPack']);
Route::get('/contacts',[ApiController::class,'calls']);
Route::get('/menus',[ApiController::class,'menus']);
Route::post('/list-products',[ApiController::class,'shoppingCard']);
Route::get('/freebies',[ApiController::class,'freebies']);

Route::middleware('auth:api')->get('/user', function (Request $request) {
    return $request->user();
});
