<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use App\Models\Club;
use App\Models\Categorie;
use App\Models\User;
class Partner extends Model
{
    use HasFactory;

    protected $fillable = [
        'name',
        'gov',
		'ville',
        'adress',
        'tel',
        'phone',
        'email',
        'link',
        'image',
    ];
    protected $hidden = [
        'created_at',
        'updated_at',
    ];

}