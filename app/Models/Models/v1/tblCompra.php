<?php

namespace App\Models\Models\v1;

use Illuminate\Database\Eloquent\Model;

class tblCompra extends Model
{
    protected $table = 'tblCompras';

    protected $primaryKey = 'id_compra';

    protected $fillable = [
        'id_usuario',
        'id_proveedor',
        'numero_comprobante',
        'tipo_comprobante',
        'fecha_compra',
        'subtotal',
        'igv',
        'total_compra',
        'observaciones',
        'estado',
        'fecha_registro'
    ];

    public $timestamps = false;

    protected $attributes = [
        'tipo_comprobante' => 'Factura',
        'subtotal' => 0.00,
        'igv' => 0.00,
        'total_compra' => 0.00,
        'estado' => 'Pendiente'
    ];

    public function usuario()
    {
        return $this->belongsTo(tblUsuario::class, 'id_usuario', 'id_usuario');
    }

    public function proveedor()
    {
        return $this->belongsTo(tblProveedore::class, 'id_proveedor', 'id_proveedor');
    }
}