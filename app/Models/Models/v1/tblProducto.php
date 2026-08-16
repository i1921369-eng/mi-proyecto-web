<?php

namespace App\Models\Models\v1;

use Illuminate\Database\Eloquent\Model;

class tblProducto extends Model
{

    protected $table = 'tblProductos';

    protected $primaryKey = 'id_producto';

    protected $fillable = [
        'codigo',
        'nombre',
        'id_categoria',
        'id_marca',
        'unidad_medida',
        'precio_compra',
        'precio_venta',
        'stock_actual',
        'stock_minimo',
        'descripcion',
        'imagen',
        'estado'
    ];

    public $timestamps = false;

    protected $attributes = [
        'precio_compra' => 0.00,
        'precio_venta' => 0.00,
        'stock_actual' => 0,
        'stock_minimo' => 5,
        'estado' => 'Activo'
    ];

    public function categoria()
    {
        return $this->belongsTo(tblCategorias::class, 'id_categoria', 'id_categoria');
    }

    public function marca()
    {
        return $this->belongsTo(tblMarca::class, 'id_marca', 'id_marca');
    }
}