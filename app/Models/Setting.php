<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use App\Models\Club;
use App\Models\Categorie;
use App\Models\User;
class Setting extends Model
{
    use HasFactory;

    protected $fillable = [
           'email',
           'phone',
           'description',
           'livraison',
           'name_specialprice',
           'percentage_vip',
           'facebook',
           'instagram',
           'youtube',
    ];
    protected $hidden = [
        'created_at',
        'updated_at',
    ];

}