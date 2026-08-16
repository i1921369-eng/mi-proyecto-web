<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Clientes y Personal - Sistema Administrativo</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link rel="stylesheet" href="{{ asset('css/gestion_usuarios.css') }}">
</head>
<body>

<!-- BARRA SUPERIOR -->
<header class="barra-superior">
    <a href="{{ route('panel_control') }}" class="btn-volver"><i class="fas fa-arrow-left"></i></a>
    <div class="titulo-panel"><i class="fas fa-users"></i>Clientes, Personal y Usuarios</div>
    <div class="acciones-usuario">
        <span class="bienvenida">Bienvenido, Josué</span>
        <a href="{{ route('inicio') }}" class="btn btn-sm btn-light">Ir a la Tienda</a>
        <a href="{{ route('cerrar_sesion') }}" class="btn btn-sm btn-naranja">Cerrar Sesión</a>
    </div>
</header>

<!-- CONTENEDOR PRINCIPAL -->
<div class="contenedor-principal">
    <!-- MENÚ LATERAL -->
    <aside class="menu-lateral">
        <nav class="navegacion">
            <a href="{{ route('panel_control') }}" class="item-menu">
                <i class="fas fa-home"></i> Inicio
            </a>
            <a href="{{ route('gestion_productos') }}" class="item-menu">
                <i class="fas fa-box"></i> Gestión de Productos
            </a>
            <a href="{{ route('gestion_categorias') }}" class="item-menu">
                <i class="fas fa-tags"></i> Categorías y Marcas
            </a>
            <a href="{{ route('gestion_ventas') }}" class="item-menu">
                <i class="fas fa-shopping-basket"></i> Pedidos y Ventas
            </a>
            <a href="{{ route('gestion_compras') }}" class="item-menu">
                <i class="fas fa-truck"></i> Compras y Proveedores
            </a>
            <a href="{{ route('gestion_usuarios') }}" class="item-menu activo">
                <i class="fas fa-users"></i> Clientes y Personal
            </a>
            <a href="{{ route('reportes') }}" class="item-menu">
                <i class="fas fa-chart-pie"></i> Reportes
            </a>
        </nav>
    </aside>

    <!-- CONTENIDO CENTRAL -->
    <main class="contenido-central">

        <!-- PESTAÑAS -->
        <ul class="nav nav-tabs mb-4" id="pestanas" role="tablist">
            <li class="nav-item" role="presentation">
                <button class="nav-link active" id="tab-clientes" data-bs-toggle="tab" data-bs-target="#contenido-clientes">
                    <i class="fas fa-user-friends me-1"></i> Clientes
                </button>
            </li>
            <li class="nav-item" role="presentation">
                <button class="nav-link" id="tab-personal" data-bs-toggle="tab" data-bs-target="#contenido-personal">
                    <i class="fas fa-user-tie me-1"></i> Personal
                </button>
            </li>
            <li class="nav-item" role="presentation">
                <button class="nav-link" id="tab-usuarios" data-bs-toggle="tab" data-bs-target="#contenido-usuarios">
                    <i class="fas fa-user-shield me-1"></i> Administradores
                </button>
            </li>
        </ul>


        <div class="tab-content">

            <!SECCIÓN CLIENTES → id_rol = 3
            <div class="tab-pane fade show active" id="contenido-clientes">
                <div class="seccion-gestion">
                    <div class="cabecera-seccion">
                        <h3><i class="fas fa-list-alt"></i> Registro de Clientes</h3>
                        <button class="btn btn-agregar-sm" data-bs-toggle="modal" data-bs-target="#modalNuevoUsuario">
                            <i class="fas fa-plus me-1"></i> Nuevo Cliente
                        </button>
                    </div>

                    <div class="tarjeta-lista">
                        <div class="input-group mb-3" style="max-width: 320px;">
                            <input type="text" class="form-control" placeholder="Buscar cliente...">
                            <span class="input-group-text"><i class="fas fa-search"></i></span>
                        </div>

                        <table class="tabla-simple">
                            <thead>
                                <tr>
                                    <th>DNI / RUC</th>
                                    <th>Nombres y Apellidos</th>
                                    <th>Teléfono</th>
                                    <th>Correo</th>
                                    <th>Estado</th>
                                    <th class="text-center">Acciones</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach(App\Models\Models\v1\tblUsuario::where('id_rol', 3)->get() as $usuario)
                                <tr>
                                    <td>{{ $usuario->dni ?? $usuario->ruc ?? '—' }}</td>
                                    <td>{{ $usuario->nombre }} {{ $usuario->apellido }}</td>
                                    <td>{{ $usuario->telefono ?? '—' }}</td>
                                    <td>{{ $usuario->email }}</td>
                                    <td><span class="badge {{ $usuario->estado == 'Activo' ? 'bg-confirmado' : 'bg-inactivo' }}">{{ $usuario->estado }}</span></td>
                                    <td class="text-center">
                                        <div class="acciones-tabla justify-content-center">
                                            <!-- BOTÓN VER -->
                                            <button class="btn-icono ver" data-bs-toggle="modal" data-bs-target="#modalVerUsuario{{ $usuario->id_usuario }}">
                                                <i class="fas fa-eye"></i>
                                            </button>
                                            <!-- BOTÓN EDITAR -->
                                            <button class="btn-icono editar" data-bs-toggle="modal" data-bs-target="#modalEditarUsuario{{ $usuario->id_usuario }}">
                                                <i class="fas fa-pen"></i>
                                            </button>
                                            <!-- BOTÓN ELIMINAR -->
                                            <form action="{{ route('eliminar_usuario', $usuario->id_usuario) }}" method="POST" class="d-inline" onsubmit="return confirm('¿Estás seguro de eliminar a este cliente? Esta acción no se puede deshacer.');">
                                                @csrf
                                                @method('DELETE')
                                                <button type="submit" class="btn-icono eliminar">
                                                    <i class="fas fa-trash"></i>
                                                </button>
                                            </form>
                                        </div>
                                    </td>
                                </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>

            <!-- ==============================================
                SECCIÓN PERSONAL → id_rol = 2
            ============================================== -->
            <div class="tab-pane fade" id="contenido-personal">
                <div class="seccion-gestion">
                    <div class="cabecera-seccion">
                        <h3><i class="fas fa-user-shield"></i> Personal del Sistema</h3>
                        <button class="btn btn-agregar-verde" data-bs-toggle="modal" data-bs-target="#modalNuevoUsuario">
                            <i class="fas fa-plus me-1"></i> Nuevo Personal
                        </button>
                    </div>

                    <div class="tarjeta-lista">
                        <div class="input-group mb-3" style="max-width: 320px;">
                            <input type="text" class="form-control" placeholder="Buscar personal...">
                            <span class="input-group-text"><i class="fas fa-search"></i></span>
                        </div>

                        <table class="tabla-simple">
                            <thead class="verde">
                                <tr>
                                    <th>DNI</th>
                                    <th>Nombres y Apellidos</th>
                                    <th>Cargo</th>
                                    <th>Estado</th>
                                    <th class="text-center">Acciones</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach(App\Models\Models\v1\tblUsuario::where('id_rol', 2)->get() as $usuario)
                                <tr>
                                    <td>{{ $usuario->dni ?? '—' }}</td>
                                    <td>{{ $usuario->nombre }} {{ $usuario->apellido }}</td>
                                    <td>{{ $usuario->cargo }}</td>
                                    <td><span class="badge {{ $usuario->estado == 'Activo' ? 'bg-confirmado' : 'bg-inactivo' }}">{{ $usuario->estado }}</span></td>
                                    <td class="text-center">
                                        <div class="acciones-tabla justify-content-center">
                                            <!--  BOTÓN VER -->
                                            <button class="btn-icono ver" data-bs-toggle="modal" data-bs-target="#modalVerUsuario{{ $usuario->id_usuario }}">
                                                <i class="fas fa-eye"></i>
                                            </button>
                                            <!--  BOTÓN EDITAR -->
                                            <button class="btn-icono editar" data-bs-toggle="modal" data-bs-target="#modalEditarUsuario{{ $usuario->id_usuario }}">
                                                <i class="fas fa-pen"></i>
                                            </button>
                                            <!--  BOTÓN ELIMINAR -->
                                            <form action="{{ route('eliminar_usuario', $usuario->id_usuario) }}" method="POST" class="d-inline" onsubmit="return confirm('¿Estás seguro de eliminar a este personal? Esta acción no se puede deshacer.');">
                                                @csrf
                                                @method('DELETE')
                                                <button type="submit" class="btn-icono eliminar">
                                                    <i class="fas fa-trash"></i>
                                                </button>
                                            </form>
                                        </div>
                                    </td>
                                </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>

            <!--SECCIÓN ADMINISTRADORES → id_rol = 1-->
            <div class="tab-pane fade" id="contenido-usuarios">
                <div class="seccion-gestion">
                    <div class="cabecera-seccion">
                        <h3><i class="fas fa-user-cog"></i> Gestión de Administradores</h3>
                        <button class="btn btn-agregar-sm" data-bs-toggle="modal" data-bs-target="#modalNuevoUsuario">
                            <i class="fas fa-plus me-1"></i> Nuevo Administrador
                        </button>
                    </div>

                    <div class="tarjeta-lista">
                        <div class="input-group mb-3" style="max-width: 320px;">
                            <input type="text" class="form-control" placeholder="Buscar administrador...">
                            <span class="input-group-text"><i class="fas fa-search"></i></span>
                        </div>

                        <table class="tabla-simple">
                            <thead>
                                <tr>
                                    <th>Nombres</th>
                                    <th>Correo Electrónico</th>
                                    <th>Rol</th>
                                    <th>Estado</th>
                                    <th class="text-center">Acciones</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach(App\Models\Models\v1\tblUsuario::where('id_rol', 1)->with('rol')->get() as $usuario)
                                <tr>
                                    <td>{{ $usuario->nombre }} {{ $usuario->apellido }}</td>
                                    <td>{{ $usuario->email }}</td>
                                    <td>{{ $usuario->rol->nombre_rol ?? 'Administrador' }}</td>
                                    <td><span class="badge {{ $usuario->estado == 'Activo' ? 'bg-confirmado' : 'bg-inactivo' }}">{{ $usuario->estado }}</span></td>
                                    <td class="text-center">
                                        <div class="acciones-tabla justify-content-center">
                                            <!--  BOTÓN VER -->
                                            <button class="btn-icono ver" data-bs-toggle="modal" data-bs-target="#modalVerUsuario{{ $usuario->id_usuario }}">
                                                <i class="fas fa-eye"></i>
                                            </button>
                                            <!--  BOTÓN EDITAR -->
                                            <button class="btn-icono editar" data-bs-toggle="modal" data-bs-target="#modalEditarUsuario{{ $usuario->id_usuario }}">
                                                <i class="fas fa-pen"></i>
                                            </button>
                                            <!--  BOTÓN ELIMINAR -->
                                            <form action="{{ route('eliminar_usuario', $usuario->id_usuario) }}" method="POST" class="d-inline" onsubmit="return confirm('¿Estás seguro de eliminar a este administrador? Esta acción no se puede deshacer.');">
                                                @csrf
                                                @method('DELETE')
                                                <button type="submit" class="btn-icono eliminar">
                                                    <i class="fas fa-trash"></i>
                                                </button>
                                            </form>
                                        </div>
                                    </td>
                                </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </main>
</div>

<!-- MODAL NUEVO USUARIO — 1 SOLO MODAL PARA TODO-->
<div class="modal fade" id="modalNuevoUsuario" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-lg">
        <div class="modal-content">
            <div class="modal-header cabecera-modal">
                <h5 class="modal-title">Registrar Nuevo Usuario</h5>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Cerrar"></button>
            </div>
            <form action="{{ route('guardar_usuario') }}" method="POST">
                @csrf
                <div class="modal-body">
                    <div class="row g-3">
                        <div class="col-md-4 campo-form">
                            <label>Rol <span class="text-danger">*</span></label>
                            <select name="id_rol" class="form-select" required>
                                <option value="">Seleccione un rol</option>
                                <option value="3">Cliente</option>
                                <option value="2">Personal</option>
                                <option value="1">Administrador</option>
                            </select>
                        </div>
                        <div class="col-md-4 campo-form">
                            <label>DNI</label>
                            <input type="text" name="dni" class="form-control" maxlength="8" placeholder="8 dígitos">
                        </div>
                        <div class="col-md-4 campo-form">
                            <label>RUC</label>
                            <input type="text" name="ruc" class="form-control" maxlength="11" placeholder="11 dígitos">
                        </div>
                        <div class="col-md-6 campo-form">
                            <label>Nombre <span class="text-danger">*</span></label>
                            <input type="text" name="nombre" class="form-control" required>
                        </div>
                        <div class="col-md-6 campo-form">
                            <label>Apellido <span class="text-danger">*</span></label>
                            <input type="text" name="apellido" class="form-control" required>
                        </div>
                        <div class="col-md-6 campo-form">
                            <label>Teléfono</label>
                            <input type="text" name="telefono" class="form-control" maxlength="15">
                        </div>
                        <div class="col-md-6 campo-form">
                            <label>Correo Electrónico <span class="text-danger">*</span></label>
                            <input type="email" name="email" class="form-control" required>
                        </div>
                        <div class="col-md-6 campo-form" id="campo-cargo">
                            <label>Cargo</label>
                            <input type="text" name="cargo" class="form-control" placeholder="Solo para Personal">
                        </div>
                        <div class="col-md-6 campo-form">
                            <label>Contraseña <span class="text-danger">*</span></label>
                            <input type="password" name="password" class="form-control" required minlength="6">
                        </div>
                        <div class="col-md-6 campo-form">
                            <label>Estado</label>
                            <select name="estado" class="form-select">
                                <option value="Activo" selected>Activo</option>
                                <option value="Inactivo">Inactivo</option>
                            </select>
                        </div>
                    </div>
                </div>
                <div class="modal-footer pie-modal">
                    <button type="button" class="btn btn-cancelar" data-bs-dismiss="modal">Cancelar</button>
                    <button type="submit" class="btn btn-guardar">Guardar Usuario</button>
                </div>
            </form>
        </div>
    </div>
</div>

<!-- MODAL VER USUARIO-->
@foreach(App\Models\Models\v1\tblUsuario::all() as $usuario)
<div class="modal fade modal-ver" id="modalVerUsuario{{ $usuario->id_usuario }}" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-lg">
        <div class="modal-content">
            <div class="modal-header cabecera-modal-ver">
                <h5 class="modal-title"><i class="fas fa-user-circle me-2"></i>Información del Usuario</h5>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Cerrar"></button>
            </div>
            <div class="modal-body">
                <div class="row g-3 info-leer">
                    <div class="col-md-4">
                        <label class="etiqueta-info">Rol</label>
                        <p class="dato-info">{{ $usuario->rol->nombre_rol ?? '—' }}</p>
                    </div>
                    <div class="col-md-4">
                        <label class="etiqueta-info">DNI</label>
                        <p class="dato-info">{{ $usuario->dni ?? '—' }}</p>
                    </div>
                    <div class="col-md-4">
                        <label class="etiqueta-info">RUC</label>
                        <p class="dato-info">{{ $usuario->ruc ?? '—' }}</p>
                    </div>
                    <div class="col-md-6">
                        <label class="etiqueta-info">Nombre</label>
                        <p class="dato-info">{{ $usuario->nombre }}</p>
                    </div>
                    <div class="col-md-6">
                        <label class="etiqueta-info">Apellido</label>
                        <p class="dato-info">{{ $usuario->apellido }}</p>
                    </div>
                    <div class="col-md-6">
                        <label class="etiqueta-info">Teléfono</label>
                        <p class="dato-info">{{ $usuario->telefono ?? '—' }}</p>
                    </div>
                    <div class="col-md-6">
                        <label class="etiqueta-info">Correo Electrónico</label>
                        <p class="dato-info">{{ $usuario->email }}</p>
                    </div>
                    @if($usuario->id_rol == 2)
                    <div class="col-md-6">
                        <label class="etiqueta-info">Cargo</label>
                        <p class="dato-info">{{ $usuario->cargo }}</p>
                    </div>
                    @endif
                    <div class="col-md-6">
                        <label class="etiqueta-info">Estado</label>
                        <p class="dato-info">
                            <span class="badge {{ $usuario->estado == 'Activo' ? 'bg-confirmado' : 'bg-inactivo' }}">
                                {{ $usuario->estado }}
                            </span>
                        </p>
                    </div>
                </div>
            </div>
            <div class="modal-footer pie-modal">
                <button type="button" class="btn btn-cerrar" data-bs-dismiss="modal">Cerrar</button>
            </div>
        </div>
    </div>
</div>
@endforeach

<!--MODAL EDITAR USUARIO-->
@foreach(App\Models\Models\v1\tblUsuario::all() as $usuario)
<div class="modal fade modal-editar" id="modalEditarUsuario{{ $usuario->id_usuario }}" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-lg">
        <div class="modal-content">
            <div class="modal-header cabecera-modal-editar">
                <h5 class="modal-title"><i class="fas fa-user-edit me-2"></i>Editar Datos del Usuario</h5>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Cerrar"></button>
            </div>
            <form action="{{ route('actualizar_usuario', $usuario->id_usuario) }}" method="POST">
                @csrf
                @method('PUT')
                <div class="modal-body">
                    <div class="row g-3">
                        <div class="col-md-4 campo-form">
                            <label>Rol <span class="text-danger">*</span></label>
                            <select name="id_rol" class="form-select" required>
                                <option value="1" {{ $usuario->id_rol == 1 ? 'selected' : '' }}>Administrador</option>
                                <option value="2" {{ $usuario->id_rol == 2 ? 'selected' : '' }}>Personal</option>
                                <option value="3" {{ $usuario->id_rol == 3 ? 'selected' : '' }}>Cliente</option>
                            </select>
                        </div>
                        <div class="col-md-4 campo-form">
                            <label>DNI</label>
                            <input type="text" name="dni" class="form-control" value="{{ $usuario->dni }}" maxlength="8">
                        </div>
                        <div class="col-md-4 campo-form">
                            <label>RUC</label>
                            <input type="text" name="ruc" class="form-control" value="{{ $usuario->ruc }}" maxlength="11">
                        </div>
                        <div class="col-md-6 campo-form">
                            <label>Nombre <span class="text-danger">*</span></label>
                            <input type="text" name="nombre" class="form-control" value="{{ $usuario->nombre }}" required>
                        </div>
                        <div class="col-md-6 campo-form">
                            <label>Apellido <span class="text-danger">*</span></label>
                            <input type="text" name="apellido" class="form-control" value="{{ $usuario->apellido }}" required>
                        </div>
                        <div class="col-md-6 campo-form">
                            <label>Teléfono</label>
                            <input type="text" name="telefono" class="form-control" value="{{ $usuario->telefono }}" maxlength="15">
                        </div>
                        <div class="col-md-6 campo-form">
                            <label>Correo Electrónico <span class="text-danger">*</span></label>
                            <input type="email" name="email" class="form-control" value="{{ $usuario->email }}" required>
                        </div>
                        <div class="col-md-6 campo-form">
                            <label>Cargo</label>
                            <input type="text" name="cargo" class="form-control" value="{{ $usuario->cargo }}" placeholder="Solo para Personal">
                        </div>
                        <div class="col-md-6 campo-form">
                            <label>Contraseña <small>(dejar vacío para no cambiar)</small></label>
                            <input type="password" name="password" class="form-control" minlength="6" placeholder="••••••">
                        </div>
                        <div class="col-md-6 campo-form">
                            <label>Estado</label>
                            <select name="estado" class="form-select">
                                <option value="Activo" {{ $usuario->estado == 'Activo' ? 'selected' : '' }}>Activo</option>
                                <option value="Inactivo" {{ $usuario->estado == 'Inactivo' ? 'selected' : '' }}>Inactivo</option>
                            </select>
                        </div>
                    </div>
                </div>
                <div class="modal-footer pie-modal">
                    <button type="button" class="btn btn-cancelar" data-bs-dismiss="modal">Cancelar</button>
                    <button type="submit" class="btn btn-guardar-cambios">Guardar Cambios</button>
                </div>
            </form>
        </div>
    </div>
</div>
@endforeach

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>