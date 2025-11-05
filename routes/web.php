<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\User\UserController;
use App\Http\Controllers\Admin\AdminController;
use App\Http\Controllers\Doctor\DoctorController;
use App\Http\Controllers\BlogController;
use App\Http\Controllers\SliderController;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\ProductController;
use App\Http\Controllers\Admin\BrandController;
use App\Http\Controllers\Admin\GammeController;
use App\Http\Controllers\CartController;
use App\Http\Controllers\PageController;
use App\Http\Controllers\FaqController;
use App\Http\Controllers\Admin\SkinController;
use App\Http\Controllers\Admin\SoinController;
use App\Http\Controllers\Admin\PubController;
use App\Http\Controllers\Admin\CommentController;
use App\Http\Controllers\VideoController;
use App\Http\Controllers\Admin\ArticleController;
use App\Http\Controllers\Admin\ProtocoleController;
use App\Http\Controllers\Admin\PackController;
/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
|
| Here is where you can register web routes for your application. These
| routes are loaded by the RouteServiceProvider within a group which
| contains the "web" middleware group. Now create something great!
|
*/
Route::get('/', [HomeController::class,'index']);
Route::get('/recherche', [ProductController::class,'search'])->name('search');
Route::get('/all-products', [ProductController::class,'allProducts']);
Route::post('/recherche', [ProductController::class,'searchProduct'])->name('search');
Route::get('/page/{name}', [HomeController::class,'getPage']);
Route::get('/our-history',[HomeController::class,'ourHistory']);
Route::get('/conseils-experts/{name}', [HomeController::class,'getBlogByName']);
//gammes
Route::get('/gammes/{name}', [HomeController::class,'getGammeByName']);
Route::get('/gammes/{cat}/{gamme}', [HomeController::class,'getProductsInGamme']);
Route::get('/gammes/{cat}/{gamme}/{product}', [HomeController::class,'getProduct']);
//bestseller product
Route::get('/best-seller/{name}', [HomeController::class,'bestseller']);
//soins et produits
Route::get('/products/{name}', [HomeController::class,'typeByName']);
Route::get('/products/{type}/{product}', [HomeController::class,'getPByType']);
//packs&coffrets
Route::get('/packs-coffrets', [HomeController::class,'listOfPacks']);
Route::get('/packs-coffrets/{name}', [HomeController::class,'packByname']);
//skintypes
Route::get('/skintypes/{name}', [HomeController::class,'skinByName']);
Route::get('/skintypes/{skin}/{product}', [HomeController::class,'getPByskin']);
//sopping cart details
Route::post('/cart/add',[CartController::class,'addToCartApi'])->name('addToCart');
Route::post('/cart/update',[CartController::class,'updateCartApi'])->name('updateCart');
Route::post('/cart/update-remove',[CartController::class,'updateRemoveCartApi']);
Route::post('/cart/remove',[CartController::class,'removeCartApi'])->name('removeCart');
Route::post('/cart/add/pack',[CartController::class,'addToCartPackApi'])->name('addToCartPack');
//checkout
Route::get('/checkout',[CartController::class,'cartList'])->name('checkout');
Route::post('/checkout',[CartController::class,'goToCheckout'])->name('checkout');
Route::post('/checkout/confirme',[CartController::class,'createOrder'])->name('confirmeorder');
Route::post('/order/addvoucher',[CartController::class,'addvoucher'])->name('voucher');
//pages
Route::post('/vip',[CartController::class,'vipdemande'])->name('vipdemande');
Route::view('/partners','site.home.para');
Route::view('/shops','site.home.shop');
Route::view('/contact','site.home.shop');
Route::view('/rendezvous','site.home.calendrier');
Route::view('/faqs','site.pages.faq');
//protocole-célèbre
Route::get('/protocole-célèbre',[PageController::class,'protocoleCelebreIndex']);
Route::get('/protocole-célèbre/{name}',[PageController::class,'protocoleCelebreVideo']);
//user create comments
Route::post('/create-comment',[HomeController::class,'create'])->name('create-comment');
//webview pages
Route::view('/calendrier','site.webview.calender');
Route::view('/privacypolicy','site.webview.privacypolicy');
Route::view('/webview/condition-club-privileges','site.webview.condition-privilege');
Route::get('/peau/typeone',[HomeController::class,'articleOne']);
Route::get('/peau/typetow',[HomeController::class,'articleTow']);
Route::get('/peau/typethree',[HomeController::class,'articleThree']);
Route::get('/peau/typefour',[HomeController::class,'articleFour']);

Auth::routes();

Route::prefix('user')->name('user.')->group(function(){
  
    Route::middleware(['guest:web','PreventBackHistory'])->group(function(){
          Route::view('/login','site.compte.login')->name('login');
          Route::view('/register','site.compte.register')->name('register');
          Route::view('/pre-login','site.compte.prelogin')->name('pre-login');
          Route::view('/recover','site.compte.recovering')->name('recover');
          Route::view('/delete-account','site.compte.delete')->name('delete-account');
          Route::post('/register',[UserController::class,'createApi'])->name('create');
          Route::post('/login',[UserController::class,'loginApi'])->name('login');
          Route::post('/pre-login',[UserController::class,'preLoginApi'])->name('pre-login');
          Route::post('/recover',[UserController::class,'recoverApi'])->name('recover');
          Route::get('/profile',[UserController::class,'myProfile'])->name('profile');
          Route::get('/orders',[UserController::class,'orders'])->name('orders');
          Route::get('/logout',[UserController::class,'logout'])->name('logout');
          
    });

    Route::middleware(['auth:web','PreventBackHistory'])->group(function(){
          
    });

});

Route::prefix('admin')->name('admin.')->group(function(){
       
    Route::middleware(['guest:admin','PreventBackHistory'])->group(function(){
          Route::view('/login','dashboard.admin.login')->name('login');
          Route::post('/check',[AdminController::class,'check'])->name('check');
    });

    Route::middleware(['auth:admin','PreventBackHistory'])->group(function(){
        Route::get('/home',[AdminController::class,'home'])->name('home');
        Route::get('/dashboard',[AdminController::class,'home']);
        Route::get('/logout',[AdminController::class,'logout'])->name('logout');
        Route::post('/image-update',[AdminController::class,'image']);
        Route::post('/menu-image/{id}',[AdminController::class,'menuUpdateImg']);
        Route::post('/phones/edit',[AdminController::class,'updatePhone']);
        //gestion compte
        Route::put('/profile/edit',[AdminController::class,'profile']);
        Route::get('/profile/edit', function () {  return view('dashboard.admin.EditprofileAdmin');});
        Route::get('/setting', function () {  return view('dashboard.admin.setting');});
        Route::post('/setting',[AdminController::class,'changepwd']);
         
        //blogs managment
        Route::get('/blogs',[BlogController::class,'index']);
        Route::get('/blogs/create',  [BlogController::class,'createBlade']);
        Route::post('/blogs/create', [BlogController::class,'create']);
        Route::get('/blogs/{id}/edit', [BlogController::class,'edit']);
        Route::put('/blogs/{id}', [BlogController::class,'update']);
        Route::get('/blogs/delete/{id}',[BlogController::class,'delete']);
        //articles managment
        Route::get('/articles',[ArticleController::class,'index']);
        Route::get('/articles/{id}/edit', [ArticleController::class,'edit']);
        Route::put('/articles/{id}', [ArticleController::class,'update']);
        //faq
        Route::get('/faqs',[FaqController::class,'index']);
        Route::get('/faqs/create',  [FaqController::class,'createBlade']);
        Route::post('/faqs/create', [FaqController::class,'create']);
        Route::get('/faqs/{id}/edit', [FaqController::class,'edit']);
        Route::put('/faqs/{id}', [FaqController::class,'update']);
        Route::get('/faqs/delete/{id}',[FaqController::class,'delete']);
        //
        Route::get('/pages',[PageController::class,'index']);
        Route::get('/pages/{id}/edit', [PageController::class,'edit']);
        Route::put('/pages/{id}', [PageController::class,'update']);
        //
        Route::get('/protocoles/create',[ProtocoleController::class,'createBlade']);
        Route::post('/protocoles/create',[ProtocoleController::class,'create']);
        Route::get('/protocoles',[ProtocoleController::class,'index']);
        Route::get('/protocoles/{id}/edit', [ProtocoleController::class,'edit']);
        Route::put('/protocoles/{id}', [ProtocoleController::class,'update']);
        //slider managment
        Route::get('/sliders',[SliderController::class,'sliders']);
        Route::get('/sliders/create', function () {return view('dashboard.admin.slider.sliderAdd');});
        Route::post('/sliders/create', [SliderController::class,'create']);
        Route::get('/sliders/{id}/edit',[SliderController::class,'editblade']);
        Route::put('/sliders/{id}', [SliderController::class,'update']);
        Route::get('/sliders/delete/{id}',[SliderController::class,'delete']);
        //videos
        Route::get('/protocole-célèbre',[PageController::class,'protocoleCelebre']);
        Route::put('/protocole-célèbre/{id}', [PageController::class,'updateP']);
        Route::get('/videos',[VideoController::class,'index']);
        Route::get('/videos/create', [VideoController::class,'createBlade']);
        Route::post('/videos/create', [VideoController::class,'create']);
        Route::get('/videos/{id}/edit',[VideoController::class,'editblade']);
        Route::put('/videos/{id}', [VideoController::class,'update']);
        Route::get('/videos/delete/{id}',[VideoController::class,'delete']);
        //avis
        Route::get('/comments/create',function () {return view('dashboard.admin.comments.create');});
        Route::post('/comments/create',[CommentController::class,'create']);
        Route::get('/comments',[CommentController::class,'comments']);
        Route::get('/comments/{id}/show',[CommentController::class,'showComment']);
        Route::get('/comments/delete/{id}',[CommentController::class,'deleteComment']);
        //banner
        Route::get('/banners',[SliderController::class,'banners']);
        Route::get('/banners/{id}/edit',[SliderController::class,'editbladeB']);
        Route::put('/banners/{id}',[SliderController::class,'updateB']);
        
         //info
        Route::get('/info',[AdminController::class,'getinfo']);
        Route::put('/info',[AdminController::class,'updateinfo']);
         //sous-marques
        Route::get('/sous-marques',[BrandController::class,'indexCat']);
        Route::get('/sous-marques/{id}/edit',[BrandController::class,'editbladeCat']);
        Route::put('/sous-marques/{id}', [BrandController::class,'updateCat']);
        Route::get('/sous-marques/update-all',[BrandController::class,'updateCats']);
        Route::get('/sous-marques/menu/{id}',[BrandController::class,'setHidden']);
        Route::get('/sous-marques/metadata/{id}', [BrandController::class,'editMetadata']);
        Route::put('/sous-marques/metadata/{id}', [BrandController::class,'updateMetadata']);
        //
        //type-peaux
        Route::get('/type-peaux',[SkinController::class,'index']);
        Route::get('/type-peaux/{id}/edit',[SkinController::class,'editblade']);
        Route::put('/type-peaux/{id}', [SkinController::class,'update']);
        Route::post('/type-peaux/create',[SkinController::class,'create']);
        Route::get('/type-peaux/create',[SkinController::class,'storeblade']);
        Route::get('/type-peaux/delete/{id}',[SkinController::class,'delete']);
        Route::get('/type-peaux/metadata/{id}', [SkinController::class,'editMetadata']);
        Route::put('/type-peaux/metadata/{id}', [SkinController::class,'updateMetadata']);
        //soins
        Route::get('/soins',[SoinController::class,'index']);
        Route::get('/soins/{id}/edit',[SoinController::class,'editblade']);
        Route::put('/soins/{id}', [SoinController::class,'update']);
        Route::get('/soins/create',[SoinController::class,'storeBlade']);
        Route::post('/soins/create',[SoinController::class,'store'])->name('create');
        Route::get('/soins/delete/{id}',[SoinController::class,'delete']);
        Route::get('/soins/metadata/{id}', [SoinController::class,'editMetadata']);
        Route::put('/soins/metadata/{id}', [SoinController::class,'updateMetadata']);
        Route::get('/soins/updateAll',[SoinController::class,'updateAll']);
        //type soins
        Route::get('/types',[SoinController::class,'indexTypeSoin']);
        Route::get('/types/{id}/edit',[SoinController::class,'editTypeSoinblade']);
        Route::put('/types/{id}', [SoinController::class,'updateTypeSoin']);
        Route::get('/types/create',function () {return view('dashboard.admin.type.add');});
        Route::post('/types/create',[SoinController::class,'createTypeSoin'])->name('create');
        Route::get('/types/delete/{id}',[SoinController::class,'deleteTypeSoin']);
        Route::get('/types/metadata/{id}', [SoinController::class,'editMetadata']);
        Route::put('/types/metadata/{id}', [SoinController::class,'updateMetadata']);
        //pubs
       Route::get('/pubs',[PubController::class,'index']);
       Route::get('/pubs/create',  [PubController::class,'createBlade']);
       Route::post('/pubs/create', [PubController::class,'create']);
       Route::get('/pubs/{id}/edit',[PubController::class,'editblade']);
       Route::put('/pubs/{id}', [PubController::class,'update']);
       Route::get('/pubs/delete/{id}',[PubController::class,'delete']);
       
        //
        Route::get('/gammes',[GammeController::class,'indexGamme']);
        Route::get('/gammes/update-all',[GammeController::class,'updateGammes']);
        Route::get('/gammes/{id}/edit',[GammeController::class,'editbladeGamme']);
        Route::put('/gammes/{id}', [GammeController::class,'updateGamme']);
        Route::get('/gammes/{id}/show',[GammeController::class,'homepage']);
        Route::get('/gammes/metadata/{id}', [GammeController::class,'editMetadata']);
        Route::put('/gammes/metadata/{id}', [GammeController::class,'updateMetadata']);
        Route::get('/gammes/menu/{id}', [GammeController::class,'showHideInMenu']);
        
        //
        Route::get('/products',[ProductController::class,'index'])->name('recherche');
        Route::get('/products/{id}/edit',[ProductController::class,'editblade']);
        Route::put('/products/{id}', [ProductController::class,'update']);
        Route::get('/products/{id}/best',[ProductController::class,'best']);
        Route::get('/products/update-all',[ProductController::class,'updateProducts']);
        Route::get('/products/show/{id}', [ProductController::class,'showHide']); 
        //video product
        Route::get('/products/video/{id}',[ProductController::class,'editVideoBlade']);
        Route::put('/products/video/{id}', [ProductController::class,'updateVideo']);
        //filtre products
        Route::get('/products/all/bestseller',[ProductController::class,'listeBestseller']);
        Route::get('/products/all/discount',[ProductController::class,'listDiscount']);
        Route::get('/products/all/hidden',[ProductController::class,'listHidden']);
        Route::get('/products/gamme/{id}',[ProductController::class,'listByGamme']);
        //search
        Route::get('/autocomplete-search', [ProductController::class, 'autocompleteSearch'])->name('autocomplete');
        Route::get('/products/metadata/{id}', [ProductController::class,'editMetadata']);
        Route::put('/products/metadata/{id}', [ProductController::class,'updateMetadata']);
        
        //packs
        Route::get('/packs',[PackController::class,'index'])->name('recherchepack');
        Route::get('/packs/{id}/edit',[PackController::class,'editblade']);
        Route::put('/packs/{id}', [PackController::class,'update']);
        Route::get('/packs/update-all',[PackController::class,'updatePacks']);
        Route::get('/packs/show/{id}', [PackController::class,'showHide']); 
        Route::get('/packs/gamme/{id}',[PackController::class,'listByGamme']);
       
        //video product
        Route::get('/packs/video/{id}',[PackController::class,'editVideoBlade']);
        Route::put('/packs/video/{id}', [PackController::class,'updateVideo']);
        //filtre packs
        Route::get('/packs/all/hidden',[PackController::class,'listHidden']);
        Route::get('/packs/all/visible',[PackController::class,'listNotHidden']);
         //search
        Route::get('/autocomplete-pack', [PackController::class, 'autocompleteSearch'])->name('autocompletepack');
        Route::get('/packs/metadata/{id}', [PackController::class,'editMetadata']);
        Route::put('/packs/metadata/{id}', [PackController::class,'updateMetadata']);
        Route::get('/packs/{id}/best',[PackController::class,'best']);
        
    });

});


