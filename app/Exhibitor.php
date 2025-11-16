<?php

namespace App;

use Illuminate\Database\Eloquent\Model;


class Exhibitor extends Model
{
    protected $fillable=["name","email","phone","name_company","accompagne_de","represente_par","membre_FENIP","domaine_activite","national_international","sous_secteur","reunion_BtoB"];
    
}
