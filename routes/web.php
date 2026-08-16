<?php

use Illuminate\Support\Facades\Route;

// RUTAS DE VISTAS DEL CLIENTE
Route::get('/inicio', function () {
    return view('cliente.inicio');
})->name('cliente.inicio');

Route::get('/catalogo', function () {
    return view('cliente.catalogo');
})->name('cliente.catalogo');

Route::get('/nosotros', function () {
    return view('cliente.nosotros'); 
})->name('cliente.nosotros');

Route::get('/carrito', function () {
    return view('cliente.carrito');
})->name('cliente.carrito');

Route::get('/cuenta', function () {
    return view('cliente.cuenta');
})->middleware('auth')->name('cliente.cuenta');

Route::get('/mis-pedidos', function () {
    return view('cliente.mis_pedidos');
})->middleware('auth')->name('cliente.mis_pedidos');

Route::get('/pagos', function () {
    return view('cliente.pagos');
})->name('cliente.pagos');

Route::get('/contacto', function () {
    return view('cliente.contacto');
})->name('cliente.contacto');

Route::get('/buscar', function (\Illuminate\Http\Request $request) {
    $busqueda = $request->get('busqueda');
    return view('cliente.catalogo', compact('busqueda'));
})->name('cliente.buscar');



// RUTA DE CERRAR SESIÓN
Route::post('/logout', function (\Illuminate\Http\Request $request) {
    auth()->logout();
    $request->session()->invalidate();
    $request->session()->regenerateToken();
    return redirect()->route('cliente.inicio')
                   ->with('exito', 'Has cerrado sesión correctamente.');
})->name('logout');


//  SOLO PÁGINAS / VISTAS 

Route::get('/panel-control', function () {
    return view('panel_control');
})->name('panel_control');

Route::get('/cerrar-sesion', function () {
    return view('cerrar_sesion');
})->name('cerrar_sesion');

Route::get('/gestion-productos', function () {
    return view('gestion_productos');
})->name('gestion_productos');

Route::get('/gestion-categorias', function () {
    return view('gestion_categorias');
})->name('gestion_categorias');

Route::get('/gestion-ventas', function () {
    return view('gestion_ventas');
})->name('gestion_ventas');

Route::get('/gestion-compras', function () {
    return view('gestion_compras');
})->name('gestion_compras');

Route::get('/gestion-usuarios', function (){
    return view('gestion_usuarios');
})->name('gestion_usuarios');

Route::get('/reportes', function (){
    return view('reportes');
})->name('reportes');

