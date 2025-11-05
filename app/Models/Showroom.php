<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Showroom extends Model
{   
    use HasFactory;
    protected $fillable = [
        'name',
        'gov',
		'ville',
        'adress',
        'tel',
        'link',
    ];
    protected $hidden = [
        'created_at',
        'updated_at',
    ];
}
