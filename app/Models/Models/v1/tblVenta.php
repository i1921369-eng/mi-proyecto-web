<?php

namespace App\Models\Models\v1;

use Illuminate\Database\Eloquent\Model;

class tblVenta extends Model
{
    

    protected $table = 'tblVentas';

    protected $primaryKey = 'id_venta';

    protected $fillable = [
        'id_pedido',
        'id_usuario',
        'numero_venta',
        'tipo_comprobante',
        'numero_comprobante',
        'fecha_venta',
        'total_venta',
        'estado',
        'observaciones'
    ];

    public $timestamps = false;

    protected $attributes = [
        'total_venta' => 0.00,
        'estado' => 'Pagada'
    ];

    public function pedido()
    {
        return $this->belongsTo(tblPedido::class, 'id_pedido', 'id_pedido');
    }

    public function usuario()
    {
        return $this->belongsTo(tblUsuario::class, 'id_usuario', 'id_usuario');
    }
}