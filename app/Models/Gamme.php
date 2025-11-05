<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use App\Models\Categorie;
use App\Models\Product;
use App\Models\Pack;
class Gamme extends Model
{
    use HasFactory;

    protected $fillable = [
       'model',
       'uuid',
       'name',
       'description',
       'skin',
       'function',
       'image',
       'show',
       'categorie_id',
       'hidden',
       'restrictedToPriviliged',
       'applyLevelDiscount',
       'meta_title',
       'meta_description',	
       'meta_keywords',	
       'meta_canonical',
       'meta_robots',
    ];
    protected $hidden = [
        'created_at',
        'updated_at',
    ];
    public function products(){
        return $this->hasMany(Product::class);
    }
    public function packs(){
        return $this->hasMany(Pack::class);
    }
    public function categorie()
    {
        return $this->belongsTo(Categorie::class,'categorie_id');
    }
}