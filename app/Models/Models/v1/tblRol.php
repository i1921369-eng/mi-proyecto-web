<?php

namespace App\Models\Models\v1;

use Illuminate\Database\Eloquent\Model;

class tblRol extends Model
{

    protected $table = 'tblRoles';

    protected $primaryKey = 'id_rol';

    protected $fillable = [
        'nombre_rol',
        'descripcion',
        'estado'
    ];

    public $timestamps = false;


    protected $attributes = [
        'estado' => 'Activo'
    ];

    public function usuarios()
    {
        return $this->hasMany(tblUsuario::class, 'id_rol', 'id_rol');
    }

    public function estaActivo()
    {
        return $this->estado === 'Activo';
    }
}