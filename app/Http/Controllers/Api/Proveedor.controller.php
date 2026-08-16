<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Models\v1\tblProveedor;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;

class ProveedorController extends Controller
{
    
    //  1. LISTAR TODOS LOS PROVEEDORES
    
    public function index()
    {
        $proveedores = tblProveedore::orderBy('id_proveedor', 'DESC')->get();

        return response()->json([
            'estado' => 'exito',
            'cantidad' => $proveedores->count(),
            'datos' => $proveedores
        ], 200);
    }

    
    //  2. CREAR NUEVO PROVEEDOR
    
    public function store(Request $request)
    {
        $validacion = Validator::make($request->all(), [
            'razon_social' => 'required|string|max:150',
            'ruc' => 'required|string|size:11|unique:tblProveedores,ruc',
            'contacto' => 'nullable|string|max:100',
            'telefono' => 'nullable|string|max:15',
            'celular' => 'nullable|string|max:15',
            'direccion' => 'nullable|string|max:255',
            'correo' => 'nullable|email|max:100',
            'estado' => 'nullable|in:Activo,Inactivo'
        ]);

        if ($validacion->fails()) {
            return response()->json([
                'estado' => 'error',
                'mensaje' => 'Error en la validación',
                'errores' => $validacion->errors()
            ], 422);
        }

        $proveedor = tblProveedore::create($request->all());

        return response()->json([
            'estado' => 'exito',
            'mensaje' => '✅ Proveedor registrado correctamente',
            'datos' => $proveedor
        ], 201);
    }

    
    //  3. VER 1 SOLO PROVEEDOR
    
    public function show($id)
    {
        $proveedor = tblProveedore::find($id);

        if (!$proveedor) {
            return response()->json([
                'estado' => 'error',
                'mensaje' => ' Proveedor NO encontrado'
            ], 404);
        }

        return response()->json([
            'estado' => 'exito',
            'datos' => $proveedor
        ], 200);
    }

    
    //  4. ACTUALIZAR PROVEEDOR
    
    public function update(Request $request, $id)
    {
        $proveedor = tblProveedore::find($id);

        if (!$proveedor) {
            return response()->json([
                'estado' => 'error',
                'mensaje' => ' Proveedor NO encontrado'
            ], 404);
        }

        $validacion = Validator::make($request->all(), [
            'razon_social' => 'required|string|max:150',
            'ruc' => 'required|string|size:11|unique:tblProveedores,ruc,'.$id.',id_proveedor',
            'contacto' => 'nullable|string|max:100',
            'telefono' => 'nullable|string|max:15',
            'celular' => 'nullable|string|max:15',
            'direccion' => 'nullable|string|max:255',
            'correo' => 'nullable|email|max:100',
            'estado' => 'nullable|in:Activo,Inactivo'
        ]);

        if ($validacion->fails()) {
            return response()->json([
                'estado' => 'error',
                'mensaje' => 'Error en la validación',
                'errores' => $validacion->errors()
            ], 422);
        }

        $proveedor->update($request->all());

        return response()->json([
            'estado' => 'exito',
            'mensaje' => ' Proveedor actualizado correctamente',
            'datos' => $proveedor
        ], 200);
    }

    
    //  5. ELIMINAR PROVEEDOR
    
    public function destroy($id)
    {
        $proveedor = tblProveedore::find($id);

        if (!$proveedor) {
            return response()->json([
                'estado' => 'error',
                'mensaje' => ' Proveedor NO encontrado'
            ], 404);
        }

        $proveedor->delete();

        return response()->json([
            'estado' => 'exito',
            'mensaje' => ' Proveedor eliminado correctamente'
        ], 200);
    }
}