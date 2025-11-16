<?php

namespace App;

use Illuminate\Database\Eloquent\Model;


class Visitor extends Model
{
    protected $fillable=["name","email","phone","name_company"];   
}
