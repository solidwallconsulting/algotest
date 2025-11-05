<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
class Menu extends Model
{
    use HasFactory;
    protected $fillable = [
        'name',
        'image',
        'is_types',
        'is_gammes',
        'is_packs'
    ];
    protected $casts = [
        'name' => 'string',
        'image' => 'string',
        'is_types' => 'boolean',
        'is_gammes' => 'boolean',
        'is_packs' => 'boolean'
    ];
    protected $hidden = [
        'created_at',
        'updated_at',
    ];
}