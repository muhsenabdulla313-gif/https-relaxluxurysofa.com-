<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Gallery extends Model
{
    protected $fillable = ['type', 'path'];



public function getImageUrlAttribute()
{
    return asset('storage/' . $this->path);
}


}




