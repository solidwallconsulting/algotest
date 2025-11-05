<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Video extends Model
{
    use HasFactory;
    protected $fillable = [
        'name',
        'image',
        'description',
        'link',
        'page_id',
        'protocole_id',
        'article_id'
    ];
}
           