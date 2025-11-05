<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use App\Models\Type;

class Soin extends Model
{
    use HasFactory;
    protected $fillable = [
        'model',
        'name',
    ];
    protected $hidden = [
        'created_at',
        'updated_at',
    ];
    public function types(){
        return $this->hasMany(Type::class)->orderBy('trie');
    }

}
