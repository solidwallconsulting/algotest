<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use App\Models\Product;
use App\Models\Soin;
class Type extends Model
{
    use HasFactory;
    protected $fillable = [
        'model',
        'name',
        'image',
        'isProduct',
        'soin_id',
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
        return $this->belongsToMany(Product::class, 'product_type');
    }
    public function soin()
    {
        return $this->belongsTo(Soin::class,'soin_id');
    }
}