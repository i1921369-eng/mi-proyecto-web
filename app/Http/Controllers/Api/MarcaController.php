<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;
use App\Models\Models\v1\tblMarca;

class MarcaController extends Controller
{
    
    //  1. LISTAR TODAS LAS MARCAS
    
    public function index()
    {
        $marcas = tblMarca::orderBy('id_marca', 'DESC')->get();
        
        return response()->json([
            'estado' => 'exito',
            'cantidad' => $marcas->count(),
            'datos' => $marcas
        ], 200);
    }

    
    // ➕ 2. CREAR NUEVA MARCA
    
    public function store(Request $request)
    {
        $validacion = Validator::make($request->all(), [
            'nombre' => 'required|string|max:100|unique:tblMarcas,nombre',
            'descripcion' => 'nullable|string|max:255',
            'logo' => 'nullable|string|max:255',
            'estado' => 'nullable|in:Activo,Inactivo'
        ]);

        if ($validacion->fails()) {
            return response()->json([
                'estado' => 'error',
                'mensaje' => 'Error en la validación',
                'errores' => $validacion->errors()
            ], 422);
        }

        $marca = tblMarca::create($request->all());

        return response()->json([
            'estado' => 'exito',
            'mensaje' => 'Marca creada correctamente ',
            'datos' => $marca
        ], 201);
    }

    
    //  3. VER 1 SOLA MARCA
    
    public function show($id)
    {
        $marca = tblMarca::find($id);

        if (!$marca) {
            return response()->json([
                'estado' => 'error',
                'mensaje' => 'Marca NO encontrada '
            ], 404);
        }

        return response()->json([
            'estado' => 'exito',
            'datos' => $marca
        ], 200);
    }

    
    //  4. ACTUALIZAR MARCA
    
    public function update(Request $request, $id)
    {
        $marca = tblMarca::find($id);

        if (!$marca) {
            return response()->json([
                'estado' => 'error',
                'mensaje' => 'Marca NO encontrada '
            ], 404);
        }

        $validacion = Validator::make($request->all(), [
            'nombre' => 'required|string|max:100|unique:tblMarcas,nombre,'.$id.',id_marca',
            'descripcion' => 'nullable|string|max:255',
            'logo' => 'nullable|string|max:255',
            'estado' => 'nullable|in:Activo,Inactivo'
        ]);

        if ($validacion->fails()) {
            return response()->json([
                'estado' => 'error',
                'mensaje' => 'Error en la validación',
                'errores' => $validacion->errors()
            ], 422);
        }

        $marca->update($request->all());

        return response()->json([
            'estado' => 'exito',
            'mensaje' => 'Marca actualizada correctamente ',
            'datos' => $marca
        ], 200);
    }

    
    //  5. ELIMINAR MARCA
    
    public function destroy($id)
    {
        $marca = tblMarca::find($id);

        if (!$marca) {
            return response()->json([
                'estado' => 'error',
                'mensaje' => 'Marca NO encontrada '
            ], 404);
        }

        $marca->delete();

        return response()->json([
            'estado' => 'exito',
            'mensaje' => 'Marca eliminada correctamente '
        ], 200);
    }
}