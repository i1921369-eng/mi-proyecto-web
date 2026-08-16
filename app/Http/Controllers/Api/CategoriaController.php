<?php

namespace App\Http\Controllers\Api; // Importar el espacio de nombres del controlador

use App\Http\Controllers\Controller; // Importar la clase base del controlador
use App\Models\Models\v1\tblCategoria; // Importar el modelo tblCategoria
use Illuminate\Http\Request; // Importar la clase Request
use Illuminate\Support\Facades\Validator; // Importar la clase Validator

class CategoriaController extends Controller // Definir la clase CategoriaController que extiende de Controller
{
    //  1. LISTAR TODAS LAS CATEGORÍAS
    public function index()
    {
        $categorias = tblCategoria::all();
        return response()->json([
            'estado' => 'exito',
            'cantidad' => $categorias->count(),
            'datos' => $categorias
        ], 200);
    }
    

    //  2. CREAR NUEVA CATEGORÍA
    public function store(Request $request)
    {
        $validacion = Validator::make($request->all(), [
            'nombre' => 'required|string|max:100|unique:tblCategorias,nombre',
            'descripcion' => 'nullable|string|max:255',
            'imagen' => 'nullable|string|max:255',
            'estado' => 'required|in:Activo,Inactivo'
        ]);

        if ($validacion->fails()) {  // Si la validación falla, devolver un error con los mensajes de validación
            return response()->json([  // Devolver un error con los mensajes de validación
                'estado' => 'error',
                'mensaje' => 'Datos incorrectos',
                'errores' => $validacion->errors()
            ], 422);
        }

        $categoria = tblCategoria::create($request->all()); // Crear una nueva categoría con los datos validados
        return response()->json([  // Devolver un mensaje de éxito con los datos de la categoría creada
            'estado' => 'exito',
            'mensaje' => 'Categoría guardada correctamente',
            'datos' => $categoria
        ], 201);
    }

    //  3. VER UNA SOLA CATEGORÍA
    public function show($id)
    {
        $categoria = tblCategoria::find($id); // Buscar la categoría por su ID
        if (!$categoria) { // Si no se encuentra la categoría
            return response()->json([ // Devolver un error indicando que la categoría no fue encontrada
                'estado' => 'error',
                'mensaje' => 'Categoría no encontrada'
            ], 404);
        }
        return response()->json([ // Devolver un mensaje de éxito con los datos de la categoría encontrada
            'estado' => 'exito',
            'datos' => $categoria
        ], 200);
    }

    //  4. ACTUALIZAR CATEGORÍA
    public function update(Request $request, $id)  // Método para actualizar una categoría existente
    {
        $categoria = tblCategoria::find($id); // Buscar la categoría por su ID
        if (!$categoria) { // Si no se encuentra la categoría
            return response()->json([ // Devolver un error indicando que la categoría no fue encontrada
                'estado' => 'error',
                'mensaje' => 'Categoría no encontrada'
            ], 404);
        }
    
        $validacion = Validator::make($request->all(), [ // Validar los datos recibidos en la solicitud 
            'nombre' => 'required|string|max:100|unique:tblCategorias,nombre,'.$id.',id_categoria',
            'descripcion' => 'nullable|string|max:255',
            'imagen' => 'nullable|string|max:255',
            'estado' => 'required|in:Activo,Inactivo'
        ]);

        if ($validacion->fails()) {    // Si la validación falla, devolver un error con los mensajes de validación
            return response()->json([   // Devolver un error con los mensajes de validación
                'estado' => 'error',
                'mensaje' => 'Datos incorrectos',
                'errores' => $validacion->errors() 
            ], 422);
        }

        $categoria->update($request->all()); // Actualizar la categoría con los datos validados
        return response()->json([ // Devolver un mensaje de éxito con los datos de la categoría actualizada
            'estado' => 'exito',
            'mensaje' => 'Categoría actualizada correctamente',
            'datos' => $categoria
        ], 200);
    }

    //  5. ELIMINAR CATEGORÍA
    public function destroy($id) // Método para eliminar una categoría existente
    {
        $categoria = tblCategoria::find($id); // Buscar la categoría por su ID
        if (!$categoria) { // Si no se encuentra la categoría
            return response()->json([ // Devolver un error indicando que la categoría no fue encontrada
                'estado' => 'error',
                'mensaje' => 'Categoría no encontrada'
            ], 404);
        }
        $categoria->delete(); // Eliminar la categoría
        return response()->json([
            'estado' => 'exito',
            'mensaje' => 'Categoría eliminada correctamente'
        ], 200);
    }
}
