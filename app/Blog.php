<?php

namespace App;

use Illuminate\Database\Eloquent\Model;


class Blog extends Model
{
    protected $fillable=['title','author_id','slug_title','date','Image','little_description','description','image2'];
}
