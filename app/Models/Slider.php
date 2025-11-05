<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use App\Models\Club;
use App\Models\Categorie;
use App\Models\User;
class Slider extends Model
{
    use HasFactory;
    public $table = 'sliders';
    protected $fillable = [
        'titre',
		'link',
		'type',
        'image',
        'video',
    ];
    protected $hidden = [
        'created_at',
        'updated_at',
    ];

}