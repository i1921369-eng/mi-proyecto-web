<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Models\v1\tblCompra;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;

class CompraController extends Controller
{

    // 1. LISTAR TODAS LAS COMPRAS

    public function index()
    {
        $compras = tblCompra::with(['usuario', 'proveedor'])
            ->orderBy('id_compra', 'DESC')
            ->get();

        return response()->json([
            'estado' => 'exito',
            'cantidad' => $compras->count(),
            'datos' => $compras
        ], 200);
    }

    
    //  2. CREAR NUEVA COMPRA

    public function store(Request $request)
    {
        $validacion = Validator::make($request->all(), [
            'id_usuario' => 'required|integer|exists:tblUsuarios,id_usuario',
            'id_proveedor' => 'required|integer|exists:tblProveedores,id_proveedor',
            'numero_comprobante' => 'nullable|string|max:50',
            'tipo_comprobante' => 'nullable|in:Boleta,Factura',
            'fecha_compra' => 'required|date',
            'subtotal' => 'required|numeric|min:0',
            'igv' => 'required|numeric|min:0',
            'total_compra' => 'required|numeric|min:0',
            'observaciones' => 'nullable|string',
            'estado' => 'nullable|in:Pendiente,Completada,Anulada'
        ]);

        if ($validacion->fails()) {
            return response()->json([
                'estado' => 'error',
                'mensaje' => 'Error en la validación',
                'errores' => $validacion->errors()
            ], 422);
        }

        $compra = tblCompra::create($request->all());

        return response()->json([
            'estado' => 'exito',
            'mensaje' => ' Compra registrada correctamente',
            'datos' => $compra
        ], 201);
    }

    
    // 3. VER 1 SOLA COMPRA
    
    public function show($id)
    {
        $compra = tblCompra::with(['usuario', 'proveedor'])->find($id);

        if (!$compra) {
            return response()->json([
                'estado' => 'error',
                'mensaje' => ' Compra NO encontrada'
            ], 404);
        }

        return response()->json([
            'estado' => 'exito',
            'datos' => $compra
        ], 200);
    }

    
    //  4. ACTUALIZAR COMPRA
    
    public function update(Request $request, $id)
    {
        $compra = tblCompra::find($id);

        if (!$compra) {
            return response()->json([
                'estado' => 'error',
                'mensaje' => ' Compra NO encontrada'
            ], 404);
        }

        $validacion = Validator::make($request->all(), [
            'id_usuario' => 'required|integer|exists:tblUsuarios,id_usuario',
            'id_proveedor' => 'required|integer|exists:tblProveedores,id_proveedor',
            'numero_comprobante' => 'nullable|string|max:50',
            'tipo_comprobante' => 'nullable|in:Boleta,Factura',
            'fecha_compra' => 'required|date',
            'subtotal' => 'required|numeric|min:0',
            'igv' => 'required|numeric|min:0',
            'total_compra' => 'required|numeric|min:0',
            'observaciones' => 'nullable|string',
            'estado' => 'nullable|in:Pendiente,Completada,Anulada'
        ]);

        if ($validacion->fails()) {
            return response()->json([
                'estado' => 'error',
                'mensaje' => 'Error en la validación',
                'errores' => $validacion->errors()
            ], 422);
        }

        $compra->update($request->all());

        return response()->json([
            'estado' => 'exito',
            'mensaje' => ' Compra actualizada correctamente',
            'datos' => $compra
        ], 200);
    }

    
    //  5. ELIMINAR COMPRA
    
    public function destroy($id)
    {
        $compra = tblCompra::find($id);

        if (!$compra) {
            return response()->json([
                'estado' => 'error',
                'mensaje' => ' Compra NO encontrada'
            ], 404);
        }

        $compra->delete();

        return response()->json([
            'estado' => 'exito',
            'mensaje' => ' Compra eliminada correctamente'
        ], 200);
    }
}