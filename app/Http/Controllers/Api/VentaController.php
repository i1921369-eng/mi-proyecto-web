<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Models\v1\tblVenta;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;

class VentaController extends Controller
{
    
    //  1. LISTAR TODAS LAS VENTAS
    
    public function index()
    {
        $ventas = tblVenta::with(['pedido', 'usuario'])
            ->orderBy('id_venta', 'DESC')
            ->get();

        return response()->json([
            'estado' => 'exito',
            'cantidad' => $ventas->count(),
            'datos' => $ventas
        ], 200);
    }

    
    //  2. CREAR NUEVA VENTA
    
    public function store(Request $request)
    {
        $validacion = Validator::make($request->all(), [
            'id_pedido' => 'nullable|integer|exists:tblPedidos,id_pedido|unique:tblVentas,id_pedido',
            'id_usuario' => 'required|integer|exists:tblUsuarios,id_usuario',
            'numero_venta' => 'required|string|max:20|unique:tblVentas,numero_venta',
            'tipo_comprobante' => 'required|in:Boleta,Factura',
            'numero_comprobante' => 'nullable|string|max:50',
            'fecha_venta' => 'nullable|date',
            'total_venta' => 'required|numeric|min:0',
            'estado' => 'nullable|in:Pagada,Anulada,Devuelta',
            'observaciones' => 'nullable|string'
        ]);

        if ($validacion->fails()) {
            return response()->json([
                'estado' => 'error',
                'mensaje' => 'Error en la validación',
                'errores' => $validacion->errors()
            ], 422);
        }

        $venta = tblVenta::create($request->all());

        return response()->json([
            'estado' => 'exito',
            'mensaje' => ' Venta registrada correctamente',
            'datos' => $venta
        ], 201);
    }

    
    //  3. VER 1 SOLA VENTA
    
    public function show($id)
    {
        $venta = tblVenta::with(['pedido', 'usuario'])->find($id);

        if (!$venta) {
            return response()->json([
                'estado' => 'error',
                'mensaje' => ' Venta NO encontrada'
            ], 404);
        }

        return response()->json([
            'estado' => 'exito',
            'datos' => $venta
        ], 200);
    }

    
    //  4. ACTUALIZAR VENTA
    
    public function update(Request $request, $id)
    {
        $venta = tblVenta::find($id);

        if (!$venta) {
            return response()->json([
                'estado' => 'error',
                'mensaje' => ' Venta NO encontrada'
            ], 404);
        }

        $validacion = Validator::make($request->all(), [
            'id_pedido' => 'nullable|integer|exists:tblPedidos,id_pedido|unique:tblVentas,id_pedido,'.$id.',id_venta',
            'id_usuario' => 'required|integer|exists:tblUsuarios,id_usuario',
            'numero_venta' => 'required|string|max:20|unique:tblVentas,numero_venta,'.$id.',id_venta',
            'tipo_comprobante' => 'required|in:Boleta,Factura',
            'numero_comprobante' => 'nullable|string|max:50',
            'fecha_venta' => 'nullable|date',
            'total_venta' => 'required|numeric|min:0',
            'estado' => 'nullable|in:Pagada,Anulada,Devuelta',
            'observaciones' => 'nullable|string'
        ]);

        if ($validacion->fails()) {
            return response()->json([
                'estado' => 'error',
                'mensaje' => 'Error en la validación',
                'errores' => $validacion->errors()
            ], 422);
        }

        $venta->update($request->all());

        return response()->json([
            'estado' => 'exito',
            'mensaje' => ' Venta actualizada correctamente',
            'datos' => $venta
        ], 200);
    }

    
    //  5. ELIMINAR VENTA
    
    public function destroy($id)
    {
        $venta = tblVenta::find($id);

        if (!$venta) {
            return response()->json([
                'estado' => 'error',
                'mensaje' => ' Venta NO encontrada'
            ], 404);
        }

        $venta->delete();

        return response()->json([
            'estado' => 'exito',
            'mensaje' => ' Venta eliminada correctamente'
        ], 200);
    }
}