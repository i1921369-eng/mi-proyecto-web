<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Models\v1\tblPedido;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;

class PedidoController extends Controller
{
    
    //  1. LISTAR TODOS LOS PEDIDOS
    
    public function index()
    {
        $pedidos = tblPedido::with(['usuario', 'direccion'])
            ->orderBy('id_pedido', 'DESC')
            ->get();

        return response()->json([
            'estado' => 'exito',
            'cantidad' => $pedidos->count(),
            'datos' => $pedidos
        ], 200);
    }

    
    //  2. CREAR NUEVO PEDIDO
    
    public function store(Request $request)
    {
        $validacion = Validator::make($request->all(), [
            'id_usuario' => 'required|integer|exists:tblUsuarios,id_usuario',
            'id_direccion' => 'nullable|integer|exists:tblDirecciones,id_direccion',
            'numero_pedido' => 'required|string|max:20|unique:tblPedidos,numero_pedido',
            'fecha_pedido' => 'nullable|date',
            'fecha_entrega' => 'nullable|date',
            'subtotal' => 'required|numeric|min:0',
            'igv' => 'required|numeric|min:0',
            'costo_envio' => 'required|numeric|min:0',
            'total' => 'required|numeric|min:0',
            'estado_pedido' => 'nullable|in:Pendiente,Confirmado,Pagado,Preparando,Enviado,Entregado,Anulado',
            'observaciones' => 'nullable|string'
        ]);

        if ($validacion->fails()) {
            return response()->json([
                'estado' => 'error',
                'mensaje' => 'Error en la validación',
                'errores' => $validacion->errors()
            ], 422);
        }

        $pedido = tblPedido::create($request->all());

        return response()->json([
            'estado' => 'exito',
            'mensaje' => ' Pedido creado correctamente',
            'datos' => $pedido
        ], 201);
    }

    
    //  3. VER 1 SOLO PEDIDO
    
    public function show($id)
    {
        $pedido = tblPedido::with(['usuario', 'direccion'])->find($id);

        if (!$pedido) {
            return response()->json([
                'estado' => 'error',
                'mensaje' => ' Pedido NO encontrado'
            ], 404);
        }

        return response()->json([
            'estado' => 'exito',
            'datos' => $pedido
        ], 200);
    }

    
    //  4. ACTUALIZAR PEDIDO
    
    public function update(Request $request, $id)
    {
        $pedido = tblPedido::find($id);

        if (!$pedido) {
            return response()->json([
                'estado' => 'error',
                'mensaje' => ' Pedido NO encontrado'
            ], 404);
        }

        $validacion = Validator::make($request->all(), [
            'id_usuario' => 'required|integer|exists:tblUsuarios,id_usuario',
            'id_direccion' => 'nullable|integer|exists:tblDirecciones,id_direccion',
            'numero_pedido' => 'required|string|max:20|unique:tblPedidos,numero_pedido,'.$id.',id_pedido',
            'fecha_pedido' => 'nullable|date',
            'fecha_entrega' => 'nullable|date',
            'subtotal' => 'required|numeric|min:0',
            'igv' => 'required|numeric|min:0',
            'costo_envio' => 'required|numeric|min:0',
            'total' => 'required|numeric|min:0',
            'estado_pedido' => 'nullable|in:Pendiente,Confirmado,Pagado,Preparando,Enviado,Entregado,Anulado',
            'observaciones' => 'nullable|string'
        ]);

        if ($validacion->fails()) {
            return response()->json([
                'estado' => 'error',
                'mensaje' => 'Error en la validación',
                'errores' => $validacion->errors()
            ], 422);
        }

        $pedido->update($request->all());

        return response()->json([
            'estado' => 'exito',
            'mensaje' => ' Pedido actualizado correctamente',
            'datos' => $pedido
        ], 200);
    }

    
    //  5. ELIMINAR PEDIDO
    
    public function destroy($id)
    {
        $pedido = tblPedido::find($id);

        if (!$pedido) {
            return response()->json([
                'estado' => 'error',
                'mensaje' => ' Pedido NO encontrado'
            ], 404);
        }

        $pedido->delete();

        return response()->json([
            'estado' => 'exito',
            'mensaje' => 'Pedido eliminado correctamente'
        ], 200);
    }
}