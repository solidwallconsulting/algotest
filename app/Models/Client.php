<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Client extends Model
{
    use HasFactory;

    /**
     * The attributes that are mass assignable.
     *
     * @var array
     */
    protected $fillable = [
        '_id',
        'phone',
        'firstname',
        'last_name' ,
        'birthDate',
        'card',
        'skintype' ,
        'adress',
        'gouvernorat' ,
        'delegation',
        'city',
        'note',
    ];    
}

  
  
 