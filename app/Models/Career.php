<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Career extends Model
{
    protected $fillable = ['title', 'location', 'type', 'description'];

public function applications()
{
    return $this->hasMany(Application::class);
}


}


