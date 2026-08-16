<?php

namespace App\Models\Models\v1;

use Illuminate\Database\Eloquent\Model;

class tblProveedor extends Model
{
    use HasFactory;

    protected $table = 'tblProveedores';

    protected $primaryKey = 'id_proveedor';

    protected $fillable = [
        'razon_social',
        'ruc',
        'contacto',
        'telefono',
        'celular',
        'direccion',
        'correo',
        'estado'
    ];

    public $timestamps = false;

    protected $attributes = [
        'estado' => 'Activo'
    ];
}