<?php

namespace App\Models\Models\v1;

use Illuminate\Database\Eloquent\Model;

class tblMarca extends Model 
{

    protected $table = 'tblMarcas';
    
    public $timestamps = false;

    protected $primaryKey = 'id_marca';

    protected $fillable = [
        'nombre',
        'descripcion',
        'logo',
        'estado'
    ];
}