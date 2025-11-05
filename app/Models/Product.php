<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use App\Models\Skintype;
use App\Models\Categorie;
use App\Models\Type;
use App\Models\Gamme;
use App\Models\Panier;
use App\Models\Pack;

class Product extends Model
{
    use HasFactory;
    public $timestamps = false;
        protected $fillable = [
            'hidden',
            'uuid',
            'name',
            'model',
            'price',
            'specialPrice',
            'bestPrice',
            'vipPrice',
            'inventory',
            'skinTypes',
            '__v',
            'description',
            'function',
            'usageTips',	
            'ingredients',
            'categorie_id',
            'image',
            'couverture',
            'video',
            'discount',	
            'discountPrice',
            'specialPriceDiscount',
	        'bestPriceDiscount',
            'vipPriceDiscount',
            'discountEnabled',
            'discountStartDate',
            'discountEndDate',
            'bestSeller',
            'meta_title',
            'meta_description',	
            'meta_keywords',	
            'meta_canonical',
            'meta_robots',
        ];
    public function categorie()
    {
        return $this->belongsTo(Categorie::class,'categorie_id');
    }
    public function skintypes(){
        return $this->belongsToMany(Skintype::class, 'product_skintype');
    }
    public function types(){
        return $this->belongsToMany(Type::class, 'product_type');
    }
    public function gamme(){
        return $this->belongsTo(Gamme::class);
    }
    public function paniers()
    {
      return $this->hasMany(Panier::class);
    }
    public function packs(){
        return $this->belongsToMany(Pack::class, 'product_pack');
    }

}