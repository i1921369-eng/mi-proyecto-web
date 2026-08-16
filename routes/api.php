<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Api\CategoriaController;

// RUTAS DE CATEGORIAS
Route::get('/categorias', [CategoriaController::class, 'index']);
Route::post('/categorias', [CategoriaController::class, 'store'])->name('guardar_categoria');
Route::get('/categorias/{id}', [CategoriaController::class, 'show']); 
Route::put('/categorias/{id}', [CategoriaController::class, 'update']);
Route::delete('/categorias/{id}', [CategoriaController::class, 'destroy']);

//  RUTAS DE PRODUCTOS

Route::get('/productos', [App\Http\Controllers\Api\ProductoController::class, 'index'])->name('productos.index');
Route::post('/productos', [App\Http\Controllers\Api\ProductoController::class, 'store'])->name('guardar_producto');
Route::get('/productos/{id}', [App\Http\Controllers\Api\ProductoController::class, 'show'])->name('productos.show');
Route::put('/productos/{id}', [App\Http\Controllers\Api\ProductoController::class, 'update'])->name('productos.update');
Route::delete('/productos/{id}', [App\Http\Controllers\Api\ProductoController::class, 'destroy'])->name('productos.destroy');

//  RUTAS DE PEDIDOS 

Route::get('/pedidos', [App\Http\Controllers\Api\PedidoController::class, 'index'])->name('pedidos.index');
Route::post('/pedidos', [App\Http\Controllers\Api\PedidoController::class, 'store'])->name('guardar_pedido');
Route::get('/pedidos/{id}', [App\Http\Controllers\Api\PedidoController::class, 'show'])->name('pedidos.show');
Route::put('/pedidos/{id}', [App\Http\Controllers\Api\PedidoController::class, 'update'])->name('pedidos.update');
Route::delete('/pedidos/{id}', [App\Http\Controllers\Api\PedidoController::class, 'destroy'])->name('pedidos.destroy');

//  RUTAS DE VENTAS — SIN "/api/" al inicio

Route::get('/ventas', [App\Http\Controllers\Api\VentaController::class, 'index'])->name('ventas.index');
Route::post('/ventas', [App\Http\Controllers\Api\VentaController::class, 'store'])->name('guardar_venta');
Route::get('/ventas/{id}', [App\Http\Controllers\Api\VentaController::class, 'show'])->name('ventas.show');
Route::put('/ventas/{id}', [App\Http\Controllers\Api\VentaController::class, 'update'])->name('ventas.update');
Route::delete('/ventas/{id}', [App\Http\Controllers\Api\VentaController::class, 'destroy'])->name('ventas.destroy');


//  RUTAS DE COMPRAS 

Route::get('/compras', [App\Http\Controllers\Api\CompraController::class, 'index'])->name('compras.index');
Route::post('/compras', [App\Http\Controllers\Api\CompraController::class, 'store'])->name('guardar_compra');
Route::get('/compras/{id}', [App\Http\Controllers\Api\CompraController::class, 'show'])->name('compras.show');
Route::put('/compras/{id}', [App\Http\Controllers\Api\CompraController::class, 'update'])->name('compras.update');
Route::delete('/compras/{id}', [App\Http\Controllers\Api\CompraController::class, 'destroy'])->name('compras.destroy');

//  RUTAS DE PROVEEDORES 

Route::get('/proveedores', [App\Http\Controllers\Api\ProveedorController::class, 'index'])->name('proveedores.index');
Route::post('/proveedores', [App\Http\Controllers\Api\ProveedorController::class, 'store'])->name('guardar_proveedor');
Route::get('/proveedores/{id}', [App\Http\Controllers\Api\ProveedorController::class, 'show'])->name('proveedores.show');
Route::put('/proveedores/{id}', [App\Http\Controllers\Api\ProveedorController::class, 'update'])->name('proveedores.update');
Route::delete('/proveedores/{id}', [App\Http\Controllers\Api\ProveedorController::class, 'destroy'])->name('proveedores.destroy');

// RUTAS DE ROLES

Route::get('/roles', [App\Http\Controllers\Api\RolController::class, 'index'])->name('roles.index');
Route::post('/roles', [App\Http\Controllers\Api\RolController::class, 'store'])->name('guardar_rol');
Route::get('/roles/{id}', [App\Http\Controllers\Api\RolController::class, 'show'])->name('roles.show');
Route::put('/roles/{id}', [App\Http\Controllers\Api\RolController::class, 'update'])->name('roles.update');
Route::delete('/roles/{id}', [App\Http\Controllers\Api\RolController::class, 'destroy'])->name('roles.destroy');

// RUTAS DE USUARIOS — CON LOS 3 FILTROS

//  Todos los usuarios
Route::get('/usuarios', [App\Http\Controllers\Api\UsuarioController::class, 'index'])->name('usuarios.index');

//  SOLO CLIENTES → id_rol = 3
Route::get('/usuarios/clientes', [App\Http\Controllers\Api\UsuarioController::class, 'clientes'])->name('usuarios.clientes');

//  SOLO PERSONAL → id_rol = 2
Route::get('/usuarios/personal', [App\Http\Controllers\Api\UsuarioController::class, 'personal'])->name('usuarios.personal');

//  SOLO ADMINISTRADORES → id_rol = 1
Route::get('/usuarios/administradores', [App\Http\Controllers\Api\UsuarioController::class, 'administradores'])->name('usuarios.administradores');

//  CRUD completo de usuarios
Route::post('/usuarios', [App\Http\Controllers\Api\UsuarioController::class, 'store'])->name('guardar_usuario');
Route::get('/usuarios/{id}', [App\Http\Controllers\Api\UsuarioController::class, 'show'])->name('usuarios.show');
Route::put('/usuarios/{id}', [App\Http\Controllers\Api\UsuarioController::class, 'update'])->name('usuarios.update');
Route::delete('/usuarios/{id}', [App\Http\Controllers\Api\UsuarioController::class, 'destroy'])->name('usuarios.destroy');


// RUTAS DE REPORTES

use App\Http\Controllers\Api\ReporteController;

Route::prefix('reportes')->group(function () {
    Route::get('/ventas', [ReporteController::class, 'reporteVentas']);
    Route::get('/pedidos', [ReporteController::class, 'reportePedidos']);
    Route::get('/productos', [ReporteController::class, 'reporteProductos']);
    Route::get('/clientes', [ReporteController::class, 'reporteClientes']);
    Route::get('/compras-proveedores', [ReporteController::class, 'reporteComprasProveedores']);
});

// Páginas del cliente
Route::get('/', [ClienteController::class, 'inicio'])->name('cliente.inicio');
Route::get('/catalogo', [ClienteController::class, 'catalogo'])->name('cliente.catalogo');
Route::get('/carrito', [ClienteController::class, 'carrito'])->name('cliente.carrito');
Route::get('/mi-cuenta', [ClienteController::class, 'miCuenta'])->middleware('auth')->name('cliente.mi_cuenta');
Route::get('/mis-pedidos', [ClienteController::class, 'misPedidos'])->middleware('auth')->name('cliente.mis_pedidos');
Route::get('/pagos', [ClienteController::class, 'pagos'])->name('cliente.pagos');
Route::get('/contacto', [ClienteController::class, 'contacto'])->name('cliente.contacto');

// Autenticación
Route::post('/logout', [SeguridadController::class, 'logout'])->name('logout');

