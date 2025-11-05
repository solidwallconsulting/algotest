<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use App\Models\Product;
use App\Models\Panier;
use App\Models\Gamme;
class Pack extends Model
{
    use HasFactory;
    protected $fillable = [
        'hidden',
        'freeDelivery',
        'uuid',
        'model',
        'name',
        'price',
        'gamme_id',
        'specialPrice',
        'description',
        'discount',
        'discountPrice',
        'discountEnabled',
        'discountStartDate',
        'discountEndDate',
        'meta_title',
        'meta_description',	
        'meta_keywords',	
        'meta_canonical',
        'meta_robots',
    ];
    
    public function products(){
        return $this->belongsToMany(Product::class, 'product_pack');
    }
    public function paniers()
    {
      return $this->hasMany(Panier::class);
    }
    public function gamme(){
        return $this->belongsTo(Gamme::class);
    }
}
