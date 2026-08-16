<?php

namespace App\Models\Models\v1;

use Illuminate\Database\Eloquent\Model;

class tblPedido extends Model
{

    protected $table = 'tblPedidos';

    protected $primaryKey = 'id_pedido';

    protected $fillable = [
        'id_usuario',
        'id_direccion',
        'numero_pedido',
        'fecha_pedido',
        'fecha_entrega',
        'subtotal',
        'igv',
        'costo_envio',
        'total',
        'estado_pedido',
        'observaciones'
    ];

    public $timestamps = false;

    protected $attributes = [
        'subtotal' => 0.00,
        'igv' => 0.00,
        'costo_envio' => 0.00,
        'total' => 0.00,
        'estado_pedido' => 'Pendiente'
    ];

    public function usuario()
    {
        return $this->belongsTo(tblUsuario::class, 'id_usuario', 'id_usuario');
    }

    public function direccion()
    {
        return $this->belongsTo(tblDireccion::class, 'id_direccion', 'id_direccion');
    }
}