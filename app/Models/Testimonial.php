<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Testimonial extends Model
{
  protected $fillable = [
        'author',
        'position',
        'message',
        'image_path',
    ];}
