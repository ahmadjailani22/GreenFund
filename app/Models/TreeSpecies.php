<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class TreeSpecies extends Model
{
    protected $fillable = ['name', 'description', 'price', 'image'];
}
