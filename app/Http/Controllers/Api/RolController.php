<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Models\v1\tblRol;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;

class RolController extends Controller
{
    
    //  1. LISTAR TODOS LOS ROLES
    
    public function index()
    {
        $roles = tblRol::orderBy('id_rol', 'ASC')->get();

        return response()->json([
            'estado' => 'exito',
            'cantidad' => $roles->count(),
            'datos' => $roles
        ], 200);
    }

    
    //  2. CREAR NUEVO ROL
    
    public function store(Request $request)
    {
        $validacion = Validator::make($request->all(), [
            'nombre_rol' => 'required|string|max:50|unique:tblRoles,nombre_rol',
            'descripcion' => 'nullable|string|max:255',
            'estado' => 'nullable|in:Activo,Inactivo'
        ]);

        if ($validacion->fails()) {
            return response()->json([
                'estado' => 'error',
                'mensaje' => 'Error en la validación',
                'errores' => $validacion->errors()
            ], 422);
        }

        $rol = tblRol::create($request->all());

        return response()->json([
            'estado' => 'exito',
            'mensaje' => ' Rol creado correctamente',
            'datos' => $rol
        ], 201);
    }

    
    //  3. VER 1 SOLO ROL
    
    public function show($id)
    {
        $rol = tblRol::find($id);

        if (!$rol) {
            return response()->json([
                'estado' => 'error',
                'mensaje' => ' Rol NO encontrado'
            ], 404);
        }

        return response()->json([
            'estado' => 'exito',
            'datos' => $rol
        ], 200);
    }

    
    //  4. ACTUALIZAR ROL
    
    public function update(Request $request, $id)
    {
        $rol = tblRol::find($id);

        if (!$rol) {
            return response()->json([
                'estado' => 'error',
                'mensaje' => ' Rol NO encontrado'
            ], 404);
        }

        $validacion = Validator::make($request->all(), [
            'nombre_rol' => 'required|string|max:50|unique:tblRoles,nombre_rol,'.$id.',id_rol',
            'descripcion' => 'nullable|string|max:255',
            'estado' => 'nullable|in:Activo,Inactivo'
        ]);

        if ($validacion->fails()) {
            return response()->json([
                'estado' => 'error',
                'mensaje' => 'Error en la validación',
                'errores' => $validacion->errors()
            ], 422);
        }

        $rol->update($request->all());

        return response()->json([
            'estado' => 'exito',
            'mensaje' => ' Rol actualizado correctamente',
            'datos' => $rol
        ], 200);
    }

    
    //  5. ELIMINAR ROL
    
    public function destroy($id)
    {
        $rol = tblRol::find($id);

        if (!$rol) {
            return response()->json([
                'estado' => 'error',
                'mensaje' => ' Rol NO encontrado'
            ], 404);
        }

        $rol->delete();

        return response()->json([
            'estado' => 'exito',
            'mensaje' => ' Rol eliminado correctamente'
        ], 200);
    }
}