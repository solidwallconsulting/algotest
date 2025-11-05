<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Protocole extends Model
{
    use HasFactory;
    protected $fillable = [
        'model',
        'name',
        'content',
        'image',
    ];
}
