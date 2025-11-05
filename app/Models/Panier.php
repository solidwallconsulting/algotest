<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use App\Models\Skintype;
use App\Models\Categorie;
use App\Models\Type;
use App\Models\Product;
use App\Models\Pack;

class Panier extends Model
{
    use HasFactory;

    protected $fillable = [
        "quantity"
    ];
    public function product()
    {
        return $this->belongsTo(Product::class);
    }
    public function pack()
    {
        return $this->belongsTo(Pack::class);
    }
}