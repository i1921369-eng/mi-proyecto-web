<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Models\v1\tblUsuario;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Facades\Hash;

class UsuarioController extends Controller
{
    
    // 1. LISTAR TODOS LOS USUARIOS
    
    public function index()
    {
        $usuarios = tblUsuario::with('rol')
            ->orderBy('id_usuario', 'DESC')
            ->get();

        return response()->json([
            'estado' => 'exito',
            'cantidad' => $usuarios->count(),
            'datos' => $usuarios
        ], 200);
    }

    
    //  2. LISTAR SOLO CLIENTES → id_rol = 3
    
    public function clientes()
    {
        $clientes = tblUsuario::with('rol')
            ->where('id_rol', 3)
            ->orderBy('id_usuario', 'DESC')
            ->get();

        return response()->json([
            'estado' => 'exito',
            'cantidad' => $clientes->count(),
            'datos' => $clientes
        ], 200);
    }

    
    //  3. LISTAR SOLO PERSONAL → id_rol = 2
    
    public function personal()
    {
        $personal = tblUsuario::with('rol')
            ->where('id_rol', 2)
            ->orderBy('id_usuario', 'DESC')
            ->get();

        return response()->json([
            'estado' => 'exito',
            'cantidad' => $personal->count(),
            'datos' => $personal
        ], 200);
    }

    
    //  4. LISTAR SOLO ADMINISTRADORES → id_rol = 1
    
    public function administradores()
    {
        $admins = tblUsuario::with('rol')
            ->where('id_rol', 1)
            ->orderBy('id_usuario', 'DESC')
            ->get();

        return response()->json([
            'estado' => 'exito',
            'cantidad' => $admins->count(),
            'datos' => $admins
        ], 200);
    }

    
    //  5. CREAR NUEVO USUARIO
    
    public function store(Request $request)
    {
        $validacion = Validator::make($request->all(), [
            'id_rol' => 'required|integer|exists:tblRoles,id_rol',
            'nombre' => 'required|string|max:100',
            'apellido' => 'required|string|max:100',
            'dni' => 'nullable|string|size:8|unique:tblUsuarios,dni',
            'ruc' => 'nullable|string|size:11|unique:tblUsuarios,ruc',
            'cargo' => 'nullable|string|max:100',
            'telefono' => 'nullable|string|max:15',
            'email' => 'required|string|email|max:150|unique:tblUsuarios,email',
            'password' => 'required|string|min:6',
            'estado' => 'nullable|in:Activo,Inactivo'
        ]);

        if ($validacion->fails()) {
            return response()->json([
                'estado' => 'error',
                'mensaje' => 'Error en la validación',
                'errores' => $validacion->errors()
            ], 422);
        }

        $datos = $request->all();
        $datos['password'] = Hash::make($datos['password']);

        $usuario = tblUsuario::create($datos);

        return response()->json([
            'estado' => 'exito',
            'mensaje' => ' Usuario creado correctamente',
            'datos' => $usuario
        ], 201);
    }

    
    //  6. VER 1 SOLO USUARIO
    
    public function show($id)
    {
        $usuario = tblUsuario::with('rol')->find($id);

        if (!$usuario) {
            return response()->json([
                'estado' => 'error',
                'mensaje' => 'Usuario NO encontrado'
            ], 404);
        }

        return response()->json([
            'estado' => 'exito',
            'datos' => $usuario
        ], 200);
    }

    
    //  7. ACTUALIZAR USUARIO
    
    public function update(Request $request, $id)
    {
        $usuario = tblUsuario::find($id);

        if (!$usuario) {
            return response()->json([
                'estado' => 'error',
                'mensaje' => ' Usuario NO encontrado'
            ], 404);
        }

        $validacion = Validator::make($request->all(), [
            'id_rol' => 'required|integer|exists:tblRoles,id_rol',
            'nombre' => 'required|string|max:100',
            'apellido' => 'required|string|max:100',
            'dni' => 'nullable|string|size:8|unique:tblUsuarios,dni,'.$id.',id_usuario',
            'ruc' => 'nullable|string|size:11|unique:tblUsuarios,ruc,'.$id.',id_usuario',
            'cargo' => 'nullable|string|max:100',
            'telefono' => 'nullable|string|max:15',
            'email' => 'required|string|email|max:150|unique:tblUsuarios,email,'.$id.',id_usuario',
            'password' => 'nullable|string|min:6',
            'estado' => 'nullable|in:Activo,Inactivo'
        ]);

        if ($validacion->fails()) {
            return response()->json([
                'estado' => 'error',
                'mensaje' => 'Error en la validación',
                'errores' => $validacion->errors()
            ], 422);
        }

        $datos = $request->all();
        if (!empty($datos['password'])) {
            $datos['password'] = Hash::make($datos['password']);
        } else {
            unset($datos['password']);
        }

        $usuario->update($datos);

        return response()->json([
            'estado' => 'exito',
            'mensaje' => ' Usuario actualizado correctamente',
            'datos' => $usuario
        ], 200);
    }

    
    //  8. ELIMINAR USUARIO
    
    public function destroy($id)
    {
        $usuario = tblUsuario::find($id);

        if (!$usuario) {
            return response()->json([
                'estado' => 'error',
                'mensaje' => ' Usuario NO encontrado'
            ], 404);
        }

        $usuario->delete();

        return response()->json([
            'estado' => 'exito',
            'mensaje' => ' Usuario eliminado correctamente'
        ], 200);
    }
}