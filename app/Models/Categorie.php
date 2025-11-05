<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use App\Models\Gamme;
use App\Models\Product;
use App\Models\User;
class Categorie extends Model
{
    use HasFactory;
    public $timestamps = false;
    protected $fillable = [
        'model',
        'hidden',
        'restrictedToPriviliged',
        'uuid',
        'name',
        'description',
        '__v',
        'meta_title',
        'meta_description',	
        'meta_keywords',	
        'meta_canonical',
        'meta_robots',
    ];
    public function products(){
        return $this->hasMany(Product::class);
      }
      public function gammes(){
        return $this->hasMany(Gamme::class);
    }
  
   
}