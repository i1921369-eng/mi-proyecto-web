<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>Gestión de Alimentos</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link rel="stylesheet" href="{{ asset('css/gestion_productos.css') }}">
</head>
<body>

<!-- BARRA SUPERIOR -->
<header class="barra-superior">
    <div class="titulo-panel">
        <a href="{{ route('panel_control') }}" class="btn-volver"><i class="fas fa-arrow-left"></i></a>
        <i class="fas fa-box-open"></i> Gestión de Alimentos
    </div>
    <div class="acciones-usuario">
        <span class="bienvenida">Bienvenido, <strong>Josué</strong></span>
        <a href="/" class="btn btn-light btn-sm mx-1">
            <i class="fas fa-store"></i> Ir a la Tienda
        </a>
        <a href="/salir" class="btn btn-naranja btn-sm">
            <i class="fas fa-sign-out-alt"></i> Cerrar Sesión
        </a>
    </div>
</header>

<div class="contenedor-principal">
    <!-- MENÚ LATERAL -->
    <aside class="menu-lateral">
        <nav class="navegacion">
            <a href="{{ route('panel_control') }}" class="item-menu">
                <i class="fas fa-home"></i> Inicio
            </a>
            <a href="{{ route('gestion_productos') }}" class="item-menu activo">
                <i class="fas fa-box-open"></i> Gestión de Productos
            </a>
            <a href="{{ route('gestion_categorias') }}" class="item-menu">
                <i class="fas fa-tags"></i> Categorías y Marcas
            </a>
            <a href="{{ route('gestion_ventas') }}" class="item-menu">
                <i class="fas fa-shopping-cart"></i> Pedidos y Ventas
            </a>
            <a href="{{ route('gestion_compras') }}" class="item-menu">
                <i class="fas fa-truck"></i> Compras y Proveedores
            </a>
            <a href="{{ route('gestion_usuarios') }}" class="item-menu">
                <i class="fas fa-users"></i> Clientes y Personal
            </a>
            <a href="{{ route('reportes') }}" class="item-menu">
                <i class="fas fa-file-pdf"></i> Reportes
            </a>
        </nav>
    </aside>

    <!-- CONTENIDO PRINCIPAL -->
    <main class="contenido-central">
        <div class="barra-acciones">
            <button class="btn btn-agregar" data-bs-toggle="modal" data-bs-target="#modalProducto">
                <i class="fas fa-plus-circle"></i> Nuevo Alimento
            </button>
            <div class="buscador">
                <i class="fas fa-search"></i>
                <input type="text" placeholder="Buscar alimento...">
            </div>
        </div>

        <div class="tarjeta-tabla">
            <div class="cabecera-tabla">
                <h3>Lista de Alimentos Registrados</h3>
            </div>
            <div class="contenedor-tabla">
                <table class="tabla-productos">
                    <thead>
                        <tr>
                            <th>Código</th>
                            <th>Nombre</th>
                            <th>Categoría</th>
                            <th>Marca</th>
                            <th>Precio Venta</th>
                            <th>Stock</th>
                            <th>Estado</th>
                            <th>Acciones</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach(App\Models\Models\v1\tblProducto::all() as $mar)
                        <tr>
                            <td>{{ $p->codigo }}</td>
                            <td>{{ $p->nombre }}</td>
                            <td>{{ $p->categoria->nombre }}</td>
                            <td>{{ $p->marca->nombre }}</td>
                            <td>S/ {{ number_format($p->precio_venta, 2) }}</td>
                            <td>{{ $p->stock_actual }}</td>
                            <td>
                                <span class="estado {{ $p->estado == 'Activo' ? 'activo' : 'inactivo' }}">
                                    {{ $p->estado }}
                                </span>
                            </td>
                            <td>
                                <button onclick="ModalEditar{{ $p->id_producto }}" 
                                        data-bs-toggle="modal" 
                                        data-bs-target="#modalEditar{{ $p->id_producto }}"
                                    class="btn btn-warning btn-sm">
                                    <i class="fas fa-edit"></i>
                                </button>

                                
                                <button onclick ="eleminarProducto{{ $p->id_producto }}" 
                                        type="button" class="btn-icono eliminar">
                                        <i class="fas fa-trash-alt"></i>
                                </button>
                                
                            </td>
                        </tr>

                        <!-- MODAL DE EDITAR PRODUCTO -->
                        <div class="modal fade" id="modalEditar{{ $p->id_producto }}" tabindex="-1" aria-labelledby="etqEditar{{ $p->id_producto }}" aria-hidden="true">
                            <div class="modal-dialog modal-lg modal-dialog-centered">
                                <div class="modal-content modal-editar-personalizado">
                                    <div class="modal-header cabecera-modal">
                                        <h5 class="modal-title">✏️ Editar Producto </h5>
                                        <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Cerrar"></button>
                                    </div>
                                    <form id="formularioEditarProducto" enctype="multipart/form-data">
                                        @csrf
                                        <input type="hidden" name="id_producto" value="{{ $p->id_producto }}" id="editar_id_producto">
                                        <div class="modal-body">
                                            <div class="fila-form">
                                                <div class="campo-form">
                                                    <label>Código de Producto</label>
                                                    <input type="text" name="codigo" class="form-control" value="{{ $p->codigo }}" required>
                                                </div>
                                                <div class="campo-form">
                                                    <label>Nombre del Producto</label>
                                                    <input type="text" name="nombre" class="form-control" value="{{ $p->nombre }}" required>
                                                </div>
                                            </div>
                                            <div class="fila-form">
                                                <div class="campo-form">
                                                    <label>Categoría</label>
                                                    <select name="id_categoria" class="form-select" required>
                                                        @foreach(App\Models\Models\v1\tblCategoria::where('estado', 'Activo')->get() as $cat)
                                                        <option value="{{ $cat->id_categoria }}" {{ $cat->id_categoria == $p->id_categoria ? 'selected' : '' }}>
                                                            {{ $cat->nombre }}
                                                        </option>
                                                        @endforeach
                                                    </select>
                                                </div>
                                                <div class="campo-form">
                                                    <label>Marca</label>
                                                    <select name="id_marca" class="form-select" required>
                                                        @foreach(App\Models\Models\v1\tblMarca::where('estado', 'Activo')->get() as $mar)
                                                        <option value="{{ $mar->id_marca }}" {{ $mar->id_marca == $p->id_marca ? 'selected' : '' }}>
                                                            {{ $mar->nombre }}
                                                        </option>
                                                        @endforeach
                                                    </select>
                                                </div>
                                            </div>
                                            <div class="fila-form">
                                                <div class="campo-form">
                                                    <label>Unidad de Medida</label>
                                                    <select name="unidad_medida" class="form-select" required>
                                                        <option value="Saco 25kg" {{ $p->unidad_medida == 'Saco 25kg' ? 'selected' : '' }}>Saco 25 kg</option>
                                                        <option value="Bolsa 5kg" {{ $p->unidad_medida == 'Bolsa 5kg' ? 'selected' : '' }}>Bolsa 5 kg</option>
                                                    </select>
                                                </div>
                                                <div class="campo-form">
                                                    <label>Precio Compra</label>
                                                    <input type="number" step="0.01" name="precio_compra" class="form-control" value="{{ $p->precio_compra }}" required>
                                                </div>
                                                <div class="campo-form">
                                                    <label>Precio Venta</label>
                                                    <input type="number" step="0.01" name="precio_venta" class="form-control" value="{{ $p->precio_venta }}" required>
                                                </div>
                                            </div>
                                            <div class="fila-form">
                                                <div class="campo-form">
                                                    <label>Stock Actual</label>
                                                    <input type="number" name="stock_actual" class="form-control" value="{{ $p->stock_actual }}" required>
                                                </div>
                                                <div class="campo-form">
                                                    <label>Stock Mínimo</label>
                                                    <input type="number" name="stock_minimo" class="form-control" value="{{ $p->stock_minimo }}" required>
                                                </div>
                                            </div>
                                            <div class="campo-form">
                                                <label>Descripción</label>
                                                <textarea name="descripcion" rows="3" class="form-control">{{ $p->descripcion }}</textarea>
                                            </div>
                                            <div class="campo-form">
                                                <label>Estado</label>
                                                <select name="estado" class="form-select" required>
                                                    <option value="Activo" {{ $p->estado == 'Activo' ? 'selected' : '' }}>Activo</option>
                                                    <option value="Inactivo" {{ $p->estado == 'Inactivo' ? 'selected' : '' }}>Inactivo</option>
                                                </select>
                                            </div>
                                        </div>
                                        <div class="modal-footer pie-modal">
                                            <button type="button" class="btn btn-cancelar" data-bs-dismiss="modal">Cancelar</button>
                                            <button type="submit" class="btn btn-guardar"> Guardar Cambios</button>
                                        </div>
                                    </form>
                                </div>
                            </div>
                        </div>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>
    </main>
</div>

<!-- MODAL NUEVO PRODUCTO -->
<div class="modal fade" id="modalProducto" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-lg">
        <div class="modal-content">
            <div class="modal-header cabecera-modal">
                <h5 class="modal-title">➕ Registrar Nuevo Alimento</h5>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Cerrar"></button>
            </div>
            <form id="formularioNuevoProducto" enctype="multipart/form-data">
                @csrf
                <input type="hidden" name="id_producto" value="" id="nuevo_id_producto">
                <div class="modal-body">
                    <div class="fila-form">
                        <div class="campo-form"><label>Código</label><input type="text" name="codigo" class="form-control" required></div>
                        <div class="campo-form"><label>Nombre</label><input type="text" name="nombre" class="form-control" required></div>
                    </div>
                    <div class="fila-form">
                        <div class="campo-form"><label>Categoría</label>
                            <select name="id_categoria" class="form-select" required>
                                <option value="">Seleccionar...</option>
                                @foreach(App\Models\Models\v1\tblCategoria::where('estado', 'Activo')->get() as $cat)
                                <option value="{{ $cat->id_categoria }}" {{ isset($p) && $cat->id_categoria == $p->id_categoria ? 'selected' : '' }}>
                                    {{ $cat->nombre }}
                                </option>
                                @endforeach
                            </select>
                        </div>
                        <div class="campo-form"><label>Marca</label>
                            <select name="id_marca" class="form-select" required>
                                <option value="">Seleccionar...</option>
                                @foreach(App\Models\Models\v1\tblMarca::where('estado', 'Activo')->get() as $mar)
                                <option value="{{ $mar->id_marca }}" {{ isset($p) && $mar->id_marca == $p->id_marca ? 'selected' : '' }}>
                                    {{ $mar->nombre }}
                                </option>
                                @endforeach
                            </select>
                        </div>
                    </div>
                    <div class="fila-form">
                        <div class="campo-form"><label>Unidad</label>
                            <select name="unidad_medida" class="form-select" required>
                                <option value="">Seleccionar...</option>
                                <option value="Saco 25kg">Saco 25kg</option>
                                <option value="Bolsa 5kg">Bolsa 5kg</option>
                            </select>
                        </div>
                        <div class="campo-form"><label>Precio Compra</label><input type="number" step="0.01" name="precio_compra" class="form-control" required></div>
                        <div class="campo-form"><label>Precio Venta</label><input type="number" step="0.01" name="precio_venta" class="form-control" required></div>
                    </div>
                    <div class="fila-form">
                        <div class="campo-form"><label>Stock Actual</label><input type="number" name="stock_actual" class="form-control" required></div>
                        <div class="campo-form"><label>Stock Mínimo</label><input type="number" name="stock_minimo" class="form-control" required></div>
                    </div>
                    <div class="campo-form"><label>Descripción</label><textarea name="descripcion" rows="3" class="form-control"></textarea></div>
                    <div class="campo-form"><label>Estado</label>
                        <select name="estado" class="form-select" required>
                            <option value="Activo">Activo</option>
                            <option value="Inactivo">Inactivo</option>
                        </select>
                    </div>
                </div>
                <div class="modal-footer pie-modal">
                    <button type="button" class="btn btn-cancelar" data-bs-dismiss="modal">Cancelar</button>
                    <button type="submit" class="btn btn-guardar">Guardar Alimento</button>
                </div>
            </form>
        </div>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>

</body>
</html>