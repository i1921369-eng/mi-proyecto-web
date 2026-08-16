<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Categorías y Marcas</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link rel="stylesheet" href="{{ asset('css/gestion_categorias.css') }}">
</head>
<body>

<!-- BARRA SUPERIOR -->
<header class="barra-superior">
    <div class="titulo-panel">
        <a href="{{ route('panel_control') }}" class="btn-volver"><i class="fas fa-arrow-left"></i></a>
        <i class="fas fa-tags"></i> Categorías y Marcas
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
            <a href="{{ route('gestion_productos') }}" class="item-menu">
                <i class="fas fa-box-open"></i> Gestión de Alimentos
            </a>
            <a href="{{ route('gestion_categorias') }}" class="item-menu activo">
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
        <div class="fila-doble">
            <!-- SECCIÓN CATEGORÍAS -->
            <div class="tarjeta-seccion">
                <div class="cabecera-seccion">
                    <h3><i class="fas fa-layer-group"></i> Categorías</h3>
                    <button class="btn btn-agregar" data-bs-toggle="modal" data-bs-target="#modalNuevaCategoria">
                        <i class="fas fa-plus"></i> Nueva
                    </button>
                </div>
                <div class="contenedor-tabla">
                    <table class="tabla-simple">
                        <thead>
                            <tr>
                                <th>Nombre</th>
                                <th>Descripción</th>
                                <th>Estado</th>
                                <th>Acciones</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach(App\Models\Models\v1\tblCategoria::all() as $cat)
                            <tr>
                                <td>{{ $cat->nombre }}</td>
                                <td>{{ Str::limit($cat->descripcion, 30) }}</td>
                                <td>
                                    <span class="estado {{ $cat->estado == 'Activo' ? 'activo' : 'inactivo' }}">
                                        {{ $cat->estado }}
                                    </span>
                                </td>
                                <td>
                                    <button type="button" class="btn-icono editar" 
                                            data-bs-toggle="modal" 
                                            data-bs-target="#modalEditarCategoria{{ $cat->id_categoria }}">
                                        <i class="fas fa-edit"></i>
                                    </button>
                                    </button>
                                        <form action="{{ route('eliminar_categoria', $cat->id_categoria) }}" method="POST" style="display:inline" 
                                                onsubmit="return confirm('¿Seguro quieres eliminar esta categoría?')">
                                                @csrf
                                                <button type="submit" class="btn-icono eliminar">
                                                    <i class="fas fa-trash-alt"></i>
                                                </button>
                                        </form>
                                </td>
                            </tr>

                            <!-- ✅ MODAL EDITAR CATEGORÍA -->
                            <div class="modal fade" id="modalEditarCategoria{{ $cat->id_categoria }}" tabindex="-1" aria-hidden="true">
                                <div class="modal-dialog modal-dialog-centered">
                                    <div class="modal-content modal-personalizado">
                                        <div class="modal-header cabecera-modal">
                                            <h5 class="modal-title">✏️ Editar Categoría</h5>
                                            <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
                                        </div>
                                        <form action="{{ route('actualizar_categoria', $cat->id_categoria) }}" method="POST">
                                            @csrf
                                            <div class="modal-body">
                                                <div class="campo-form">
                                                    <label>Nombre de la Categoría</label>
                                                    <input type="text" name="nombre" class="form-control" value="{{ $cat->nombre }}" required>
                                                </div>
                                                <div class="campo-form">
                                                    <label>Descripción</label>
                                                    <textarea name="descripcion" rows="3" class="form-control">{{ $cat->descripcion }}</textarea>
                                                </div>
                                                <div class="campo-form">
                                                    <label>Estado</label>
                                                    <select name="estado" class="form-select" required>
                                                        <option value="Activo" {{ $cat->estado == 'Activo' ? 'selected' : '' }}>Activo</option>
                                                        <option value="Inactivo" {{ $cat->estado == 'Inactivo' ? 'selected' : '' }}>Inactivo</option>
                                                    </select>
                                                </div>
                                            </div>
                                            <div class="modal-footer pie-modal">
                                                <button type="button" class="btn btn-cancelar" data-bs-dismiss="modal">Cancelar</button>
                                                <button type="submit" class="btn btn-guardar">Guardar Cambios</button>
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

            <!-- SECCIÓN MARCAS -->
            <div class="tarjeta-seccion">
                <div class="cabecera-seccion">
                    <h3><i class="fas fa-certificate"></i> Marcas</h3>
                    <button class="btn btn-agregar" data-bs-toggle="modal" data-bs-target="#modalNuevaMarca">
                        <i class="fas fa-plus"></i> Nueva
                    </button>
                </div>
                <div class="contenedor-tabla">
                    <table class="tabla-simple">
                        <thead>
                            <tr>
                                <th>Nombre</th>
                                <th>Descripción</th>
                                <th>Estado</th>
                                <th>Acciones</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach(App\Models\Models\v1\tblMarca::all() as $mar)
                            <tr>
                                <td>{{ $mar->nombre }}</td>
                                <td>{{ Str::limit($mar->descripcion, 30) }}</td>
                                <td>
                                    <span class="estado {{ $mar->estado == 'Activo' ? 'activo' : 'inactivo' }}">
                                        {{ $mar->estado }}
                                    </span>
                                </td>
                                <td>
                                    <button type="button" class="btn-icono editar" 
                                            data-bs-toggle="modal" 
                                            data-bs-target="#modalEditarMarca{{ $mar->id_marca }}">
                                        <i class="fas fa-edit"></i>
                                    </button>
                                    
                                    <form action="{{ route('eliminar_marca', $mar->id_marca) }}" method="POST" style="display:inline" 
                                            onsubmit="return confirm('¿Seguro quieres eliminar esta marca?')">
                                            @csrf
                                            <button type="submit" class="btn-icono eliminar">
                                                <i class="fas fa-trash-alt"></i>
                                            </button>
                                    </form>
                                    
                                </td>
                            </tr>

                            <!-- MODAL EDITAR MARCA -->
                            <div class="modal fade" id="modalEditarMarca{{ $mar->id_marca }}" tabindex="-1" aria-hidden="true">
                                <div class="modal-dialog modal-dialog-centered">
                                    <div class="modal-content modal-personalizado">
                                        <div class="modal-header cabecera-modal">
                                            <h5 class="modal-title">✏️ Editar Marca</h5>
                                            <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
                                        </div>
                                        <form action="{{ route('actualizar_marca', $mar->id_marca) }}" method="POST">
                                            @csrf
                                            <div class="modal-body">
                                                <div class="campo-form">
                                                    <label>Nombre de la Marca</label>
                                                    <input type="text" name="nombre" class="form-control" value="{{ $mar->nombre }}" required>
                                                </div>
                                                <div class="campo-form">
                                                    <label>Descripción</label>
                                                    <textarea name="descripcion" rows="3" class="form-control">{{ $mar->descripcion }}</textarea>
                                                </div>
                                                <div class="campo-form">
                                                    <label>Estado</label>
                                                    <select name="estado" class="form-select" required>
                                                        <option value="Activo" {{ $mar->estado == 'Activo' ? 'selected' : '' }}>Activo</option>
                                                        <option value="Inactivo" {{ $mar->estado == 'Inactivo' ? 'selected' : '' }}>Inactivo</option>
                                                    </select>
                                                </div>
                                            </div>
                                            <div class="modal-footer pie-modal">
                                                <button type="button" class="btn btn-cancelar" data-bs-dismiss="modal">Cancelar</button>
                                                <button type="submit" class="btn btn-guardar">Guardar Cambios</button>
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
        </div>
    </main>
</div>

<!-- MODAL NUEVA CATEGORÍA -->
<div class="modal fade" id="modalNuevaCategoria" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content modal-personalizado">
            <div class="modal-header cabecera-modal">
                <h5 class="modal-title">➕ Nueva Categoría</h5>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
            </div>
            <form id=formNuevaCategoria>
                @csrf
                <div class="modal-body">
                    <div class="campo-form">
                        <label>Nombre</label>
                        <input type="text" name="nombre" class="form-control" required>
                    </div>
                    <div class="campo-form">
                        <label>Descripción</label>
                        <textarea name="descripcion" rows="3" class="form-control"></textarea>
                    </div>
                    <div class="campo-form">
                        <label>Estado</label>
                        <select name="estado" class="form-select" required>
                            <option value="Activo">Activo</option>
                            <option value="Inactivo">Inactivo</option>
                        </select>
                    </div>
                </div>
                <div class="modal-footer pie-modal">
                    <button type="button" class="btn btn-cancelar" data-bs-dismiss="modal">Cancelar</button>
                    <button type="submit" class="btn btn-guardar">Registrar</button>
                </div>
            </form>
        </div>
    </div>
</div>

<!-- MODAL NUEVA MARCA -->
<div class="modal fade" id="modalNuevaMarca" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content modal-personalizado">
            <div class="modal-header cabecera-modal">
                <h5 class="modal-title">➕ Nueva Marca</h5>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
            </div>
            <form id=formNuevaMarca>
                @csrf
                <div class="modal-body">
                    <div class="campo-form">
                        <label>Nombre</label>
                        <input type="text" name="nombre" class="form-control" required>
                    </div>
                    <div class="campo-form">
                        <label>Descripción</label>
                        <textarea name="descripcion" rows="3" class="form-control"></textarea>
                    </div>
                    <div class="campo-form">
                        <label>Estado</label>
                        <select name="estado" class="form-select" required>
                            <option value="Activo">Activo</option>
                            <option value="Inactivo">Inactivo</option>
                        </select>
                    </div>
                </div>
                <div class="modal-footer pie-modal">
                    <button type="button" class="btn btn-cancelar" data-bs-dismiss="modal">Cancelar</button>
                    <button type="submit" class="btn btn-guardar">Registrar</button>
                </div>
            </form>
        </div>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>