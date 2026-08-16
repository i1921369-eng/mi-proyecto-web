<?php

namespace App\Models\Models\v1;

use Illuminate\Database\Eloquent\Model;

class tblCategoria extends Model
{
    protected $table = 'tblCategorias';

    public $timestamps = false;

    protected $primaryKey = 'id_categoria';

    protected $fillable = [
        'nombre',
        'descripcion',
        'imagen',
        'estado',
        'fecha_registro',
    ];
}

