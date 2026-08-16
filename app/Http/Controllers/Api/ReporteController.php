<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Models\v1\tblVenta;
use App\Models\Models\v1\tblPedido;
use App\Models\Models\v1\tblProducto;
use App\Models\Models\v1\tblCliente;
use App\Models\Models\v1\tblCompra;
use App\Models\Models\v1\tblProveedor;
use Illuminate\Http\Request;
use Carbon\Carbon;  

class ReporteController extends Controller
{
    
    //  REPORTE DE VENTAS
    
    public function reporteVentas(Request $request)
    {
        $fechaInicio = $request->query('fecha_inicio') 
            ? Carbon::parse($request->query('fecha_inicio')) 
            : Carbon::now()->subDays(30);
            
        $fechaFin = $request->query('fecha_fin') 
            ? Carbon::parse($request->query('fecha_fin')) 
            : Carbon::now();

        $ventas = tblVenta::with(['detalles.producto', 'usuario'])
            ->whereBetween('fecha_venta', [$fechaInicio->startOfDay(), $fechaFin->endOfDay()])
            ->orderBy('fecha_venta', 'desc')
            ->get();

        $totalVentas = round($ventas->sum('total'), 2);
        $cantidadVentas = $ventas->count();
        $metodosPago = $ventas->groupBy('metodo_pago')->map->count();

        $productosMasVendidos = collect();
        foreach ($ventas as $venta) {
            foreach ($venta->detalles as $detalle) {
                $prodId = $detalle->id_producto;
                if ($productosMasVendidos->has($prodId)) {
                    $productosMasVendidos[$prodId]['cantidad'] += $detalle->cantidad;
                    $productosMasVendidos[$prodId]['subtotal'] += $detalle->subtotal;
                } else {
                    $productosMasVendidos->put($prodId, [
                        'nombre' => $detalle->producto->nombre_producto ?? 'Sin nombre',
                        'cantidad' => $detalle->cantidad,
                        'subtotal' => $detalle->subtotal
                    ]);
                }
            }
        }

        return response()->json([
            'estado' => 'exito',
            'rango_fechas' => [
                'inicio' => $fechaInicio->toDateString(),
                'fin' => $fechaFin->toDateString()
            ],
            'datos' => [
                'total_ventas' => $totalVentas,
                'cantidad_ventas' => $cantidadVentas,
                'metodos_pago' => $metodosPago,
                'productos_mas_vendidos' => $productosMasVendidos->sortByDesc('cantidad')->values()
            ]
        ], 200);
    }

    
    //  REPORTE DE PEDIDOS
    
    public function reportePedidos(Request $request)
    {
        $fechaInicio = $request->query('fecha_inicio') 
            ? Carbon::parse($request->query('fecha_inicio')) 
            : Carbon::now()->subDays(30);
            
        $fechaFin = $request->query('fecha_fin') 
            ? Carbon::parse($request->query('fecha_fin')) 
            : Carbon::now();

        $pedidos = tblPedido::with(['cliente', 'usuario', 'detalles.producto'])
            ->whereBetween('fecha_pedido', [$fechaInicio->startOfDay(), $fechaFin->endOfDay()])
            ->orderBy('fecha_pedido', 'desc')
            ->get();

        $porEstado = $pedidos->groupBy('estado')->map->count();
        
        $clientesFrecuentes = $pedidos->groupBy('id_cliente')
            ->map(function ($grupo) {
                return [
                    'cliente' => $grupo->first()->cliente->nombre_completo ?? 'Sin nombre',
                    'cantidad_pedidos' => $grupo->count(),
                    'total_gastado' => round($grupo->sum('total'), 2)
                ];
            })
            ->sortByDesc('cantidad_pedidos')
            ->values();

        $pedidosEntregados = $pedidos->where('estado', 'entregado');
        $tiempoPromedioEntrega = 0;
        if ($pedidosEntregados->count()) {
            $tiempoTotal = 0;
            foreach ($pedidosEntregados as $p) {
                if ($p->fecha_entrega) {
                    $tiempoTotal += Carbon::parse($p->fecha_pedido)
                        ->diffInHours(Carbon::parse($p->fecha_entrega));
                }
            }
            $tiempoPromedioEntrega = round($tiempoTotal / $pedidosEntregados->count(), 1);
        }

        return response()->json([
            'estado' => 'exito',
            'rango_fechas' => [
                'inicio' => $fechaInicio->toDateString(),
                'fin' => $fechaFin->toDateString()
            ],
            'datos' => [
                'cantidad_pedidos' => $pedidos->count(),
                'por_estado' => $porEstado,
                'tiempo_promedio_entrega_horas' => $tiempoPromedioEntrega,
                'clientes_frecuentes' => $clientesFrecuentes
            ]
        ], 200);
    }

    
    //  REPORTE DE PRODUCTOS
    
    public function reporteProductos(Request $request)
    {
        $productos = tblProducto::with('categoria', 'marca')
            ->orderBy('stock')
            ->get();

        $bajoStock = $productos->where('stock', '<=', 5);
        $totalProductos = $productos->count();
        $valorInventario = round($productos->sum(function ($p) {
            return $p->precio * $p->stock;
        }), 2);

        $productosVendidos = collect();
        $ventas = tblVenta::with('detalles')->get();
        foreach ($ventas as $venta) {
            foreach ($venta->detalles as $detalle) {
                $id = $detalle->id_producto;
                if ($productosVendidos->has($id)) {
                    $productosVendidos[$id]['cantidad'] += $detalle->cantidad;
                } else {
                    $productosVendidos->put($id, [
                        'nombre' => $detalle->producto->nombre_producto ?? 'Sin nombre',
                        'cantidad' => $detalle->cantidad
                    ]);
                }
            }
        }

        return response()->json([
            'estado' => 'exito',
            'datos' => [
                'total_productos' => $totalProductos,
                'valor_inventario' => $valorInventario,
                'productos_bajo_stock' => $bajoStock->values(),
                'productos_mas_vendidos' => $productosVendidos->sortByDesc('cantidad')->values(),
                'productos_menos_vendidos' => $productosVendidos->sortBy('cantidad')->values()
            ]
        ], 200);
    }

    
    //  REPORTE DE CLIENTES
    
    public function reporteClientes(Request $request)
    {
        $clientes = tblCliente::with(['ventas', 'pedidos'])->get();

        $datosClientes = $clientes->map(function ($cliente) {
            $totalCompras = round($cliente->ventas->sum('total'), 2);
            $cantidadCompras = $cliente->ventas->count();
            $cantidadPedidos = $cliente->pedidos->count();
            $ultimaCompra = $cliente->ventas->max('fecha_venta');

            return [
                'id_cliente' => $cliente->id_cliente,
                'nombre_completo' => $cliente->nombre_completo,
                'telefono' => $cliente->telefono,
                'email' => $cliente->email,
                'total_compras' => $totalCompras,
                'cantidad_compras' => $cantidadCompras,
                'cantidad_pedidos' => $cantidadPedidos,
                'ultima_compra' => $ultimaCompra ? Carbon::parse($ultimaCompra)->toDateString() : 'Sin compras',
                'estado' => $cliente->estado
            ];
        });

        return response()->json([
            'estado' => 'exito',
            'datos' => $datosClientes
        ], 200);
    }

    
    //  REPORTE DE COMPRAS Y PROVEEDORES
    
    public function reporteComprasProveedores(Request $request)
    {
        $fechaInicio = $request->query('fecha_inicio') 
            ? Carbon::parse($request->query('fecha_inicio')) 
            : Carbon::now()->subDays(30);
            
        $fechaFin = $request->query('fecha_fin') 
            ? Carbon::parse($request->query('fecha_fin')) 
            : Carbon::now();

        $compras = tblCompra::with(['proveedor', 'detalles.producto', 'usuario'])
            ->whereBetween('fecha_compra', [$fechaInicio->startOfDay(), $fechaFin->endOfDay()])
            ->orderBy('fecha_compra', 'desc')
            ->get();

        $totalCompras = round($compras->sum('total'), 2);
        $cantidadCompras = $compras->count();

        $proveedoresMasUsados = $compras->groupBy('id_proveedor')
            ->map(function ($grupo) {
                return [
                    'proveedor' => $grupo->first()->proveedor->nombre_empresa ?? 'Sin nombre',
                    'cantidad_compras' => $grupo->count(),
                    'total_gastado' => round($grupo->sum('total'), 2)
                ];
            })
            ->sortByDesc('cantidad_compras')
            ->values();

        return response()->json([
            'estado' => 'exito',
            'rango_fechas' => [
                'inicio' => $fechaInicio->toDateString(),
                'fin' => $fechaFin->toDateString()
            ],
            'datos' => [
                'total_compras' => $totalCompras,
                'cantidad_compras' => $cantidadCompras,
                'proveedores_mas_usados' => $proveedoresMasUsados,
                'detalle_compras' => $compras
            ]
        ], 200);
    }
}