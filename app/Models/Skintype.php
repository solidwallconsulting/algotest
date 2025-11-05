<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use App\Models\Product;

class Skintype extends Model
{
    use HasFactory;
    protected $fillable = [
        'name',
        'model',
        'description',
        'image',
        'trie',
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
        return $this->belongsToMany(Product::class, 'product_skintype');
    }

}