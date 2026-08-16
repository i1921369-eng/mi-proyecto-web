<?php

namespace App\Models\Models\v1;

use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

class tblUsuario extends Authenticatable
{
    use Notifiable;

    protected $table = 'tblUsuarios';

    protected $primaryKey = 'id_usuario';

    protected $fillable = [
        'id_rol',
        'nombre',
        'apellido',
        'dni',
        'ruc',
        'cargo',
        'telefono',
        'email',
        'password',
        'estado',
        'fecha_ultimo_acceso'
    ];

    protected $hidden = [
        'password',
        'remember_token'
    ];

    public $timestamps = false;

    protected $attributes = [
        'estado' => 'Activo'
    ];

    public function rol()
    {
        return $this->belongsTo(tblRol::class, 'id_rol', 'id_rol');
    }

    public function esAdministrador()
    {
        return $this->id_rol === 1;
    }

    public function esPersonal()
    {
        return $this->id_rol === 2;
    }

    public function esCliente()
    {
        return $this->id_rol === 3;
    }

    public function getNombreCompletoAttribute()
    {
        return "{$this->nombre} {$this->apellido}";
    }

    // ✅ ¿Está activo?
    public function estaActivo()
    {
        return $this->estado === 'Activo';
    }
}