<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Models\v1\tblProducto;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;

class ProductoController extends Controller
{
    
    //  1. LISTAR TODOS LOS PRODUCTOS
    
    public function index()
    {
        $productos = tblProducto::with(['categoria', 'marca'])
            ->orderBy('id_producto', 'DESC')
            ->get();

        return response()->json([
            'estado' => 'exito',
            'cantidad' => $productos->count(),
            'datos' => $productos
        ], 200);
    }

    
    //  2. CREAR NUEVO PRODUCTO
    
    public function store(Request $request)
    {
        $validacion = Validator::make($request->all(), [
            'codigo' => 'required|string|max:50|unique:tblProductos,codigo',
            'nombre' => 'required|string|max:150',
            'id_categoria' => 'required|integer|exists:tblCategorias,id_categoria',
            'id_marca' => 'required|integer|exists:tblMarcas,id_marca',
            'unidad_medida' => 'required|in:Saco 25kg,Bolsa 5kg,Kg,Unidad,Litro',
            'precio_compra' => 'required|numeric|min:0',
            'precio_venta' => 'required|numeric|min:0',
            'stock_actual' => 'required|integer|min:0',
            'stock_minimo' => 'required|integer|min:0',
            'descripcion' => 'nullable|string',
            'imagen' => 'nullable|string|max:255',
            'estado' => 'nullable|in:Activo,Inactivo,Agotado'
        ]);

        if ($validacion->fails()) {
            return response()->json([
                'estado' => 'error',
                'mensaje' => 'Error en la validación',
                'errores' => $validacion->errors()
            ], 422);
        }

        $producto = tblProducto::create($request->all());

        return response()->json([
            'estado' => 'exito',
            'mensaje' => ' Producto creado correctamente',
            'datos' => $producto
        ], 201);
    }

    
    //  3. VER 1 SOLO PRODUCTO
    
    public function show($id)
    {
        $producto = tblProducto::with(['categoria', 'marca'])->find($id);

        if (!$producto) {
            return response()->json([
                'estado' => 'error',
                'mensaje' => ' Producto NO encontrado'
            ], 404);
        }

        return response()->json([
            'estado' => 'exito',
            'datos' => $producto
        ], 200);
    }

    
    //  4. ACTUALIZAR PRODUCTO
    
    public function update(Request $request, $id)
    {
        $producto = tblProducto::find($id);

        if (!$producto) {
            return response()->json([
                'estado' => 'error',
                'mensaje' => ' Producto NO encontrado'
            ], 404);
        }

        $validacion = Validator::make($request->all(), [
            'codigo' => 'required|string|max:50|unique:tblProductos,codigo,'.$id.',id_producto',
            'nombre' => 'required|string|max:150',
            'id_categoria' => 'required|integer|exists:tblCategorias,id_categoria',
            'id_marca' => 'required|integer|exists:tblMarcas,id_marca',
            'unidad_medida' => 'required|in:Saco 25kg,Bolsa 5kg,Kg,Unidad,Litro',
            'precio_compra' => 'required|numeric|min:0',
            'precio_venta' => 'required|numeric|min:0',
            'stock_actual' => 'required|integer|min:0',
            'stock_minimo' => 'required|integer|min:0',
            'descripcion' => 'nullable|string',
            'imagen' => 'nullable|string|max:255',
            'estado' => 'nullable|in:Activo,Inactivo,Agotado'
        ]);

        if ($validacion->fails()) {
            return response()->json([
                'estado' => 'error',
                'mensaje' => 'Error en la validación',
                'errores' => $validacion->errors()
            ], 422);
        }

        $producto->update($request->all());

        return response()->json([
            'estado' => 'exito',
            'mensaje' => ' Producto actualizado correctamente',
            'datos' => $producto
        ], 200);
    }

    
    //  5. ELIMINAR PRODUCTO
    
    public function destroy($id)
    {
        $producto = tblProducto::find($id);

        if (!$producto) {
            return response()->json([
                'estado' => 'error',
                'mensaje' => ' Producto NO encontrado'
            ], 404);
        }

        $producto->delete();

        return response()->json([
            'estado' => 'exito',
            'mensaje' => ' Producto eliminado correctamente'
        ], 200);
    }
}