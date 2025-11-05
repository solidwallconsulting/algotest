<?php

namespace App\Providers;

use Illuminate\Support\ServiceProvider;
use Illuminate\Pagination\Paginator;
use Illuminate\Support\Facades\View;
use App\Models\Categorie;
use App\Models\Blog;
use App\Models\Slider;
use App\Models\Banner;
use App\Models\Setting;
use App\Models\Type;
use App\Models\Gamme;
use App\Models\Skintype;
use App\Models\Partner;
use App\Models\Showroom;
use App\Models\Faq;
use App\Models\Page;
use App\Models\Pub;
use App\Models\Soin;
use Carbon\Carbon;
class AppServiceProvider extends ServiceProvider
{
    /**
     * Register any application services.
     *
     * @return void
     */
    public function register()
    {
        //
    }

    /**
     * Bootstrap any application services.
     *
     * @return void
     */
    public function boot()
    {
        Paginator::useBootstrap();
 
        View::composer('*', function($view)
        {   
            $types= Type::all();
            $soins= Soin::all();
            $pubs=Pub::all();
            $skintypes= Skintype::orderBy('trie')->get();
            $categories= Categorie::where('hidden',0)->get();
            $slider = Slider::where('id',1)->first();
            $bannerone = Banner::where('id',1)->first();
            $bannertow = Banner::where('id',2)->first();
            $blogs = Blog::where('id','!=',3)->where('id','!=',4)->where('id','!=',5)->where('id','!=',6)->where('id','!=',7)->orderBy('id', 'desc')->take(3)->get();
            $info=Setting::where('id', 1)->first();
            $partners=Partner::all();
            $showroom=Showroom::all();
            $faqs=Faq::all();
            $fones=Page::where('footer','=','La marque')->get();
            $ftows=Page::where('footer','=','Service consommateurs')->get();
            $view->with('pubs', $pubs)->with('fones', $fones)->with('ftows', $ftows)->with('faqs', $faqs)->with('showroom', $showroom)->with('partners', $partners)->with('skintypes', $skintypes)->with('soins', $soins)->with('types', $types)->with('categories', $categories)->with('bannerone', $bannerone)->with('bannertow', $bannertow)->with('slider', $slider)->with('blogs', $blogs)->with('info', $info);
        });
    

    }
}
