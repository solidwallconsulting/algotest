<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use App\Models\Club;
use App\Models\Categorie;
use App\Models\User;
class Blog extends Model
{
    use HasFactory;

    protected $fillable = [
        'titre',
        'description',
        'image',
    ];
    protected $hidden = [
        'created_at',
        'updated_at',
    ];

}