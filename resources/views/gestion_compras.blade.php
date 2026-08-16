<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Compras y Proveedores - Sistema Administrativo</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link rel="stylesheet" href="{{ asset('css/gestion_compras.css') }}">
</head>
<body>

<!-- BARRA SUPERIOR -->
<header class="barra-superior">
    <a href="{{ route('panel_control') }}" class="btn-volver"><i class="fas fa-arrow-left"></i></a>
    <div class="titulo-panel"><i class="fas fa-truck"></i>Compras y Proveedores</div>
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
            <a href="{{ route('gestion_compras') }}" class="item-menu activo">
                <i class="fas fa-truck"></i> Compras y Proveedores
            </a>
            <a href="{{ route('gestion_usuarios') }}" class="item-menu">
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
                <button class="nav-link active" id="tab-compras" data-bs-toggle="tab" data-bs-target="#contenido-compras">
                    <i class="fas fa-shopping-bag me-1"></i> Compras Realizadas
                </button>
            </li>
            <li class="nav-item" role="presentation">
                <button class="nav-link" id="tab-proveedores" data-bs-toggle="tab" data-bs-target="#contenido-proveedores">
                    <i class="fas fa-building me-1"></i> Proveedores
                </button>
            </li>
        </ul>

        <div class="tab-content">

            <!-- SECCIÓN COMPRAS -->
            <div class="tab-pane fade show active" id="contenido-compras">
                <div class="seccion-gestion">
                    <div class="cabecera-seccion">
                        <h3><i class="fas fa-list-alt"></i> Registro de Compras</h3>
                        <button class="btn btn-agregar-sm" data-bs-toggle="modal" data-bs-target="#modalNuevaCompra">
                            <i class="fas fa-plus me-1"></i> Nueva Compra
                        </button>
                    </div>

                    <div class="tarjeta-lista">
                        <div class="input-group mb-3" style="max-width: 320px;">
                            <input type="text" class="form-control" placeholder="Buscar compra...">
                            <span class="input-group-text"><i class="fas fa-search"></i></span>
                        </div>

                        <table class="tabla-simple">
                            <thead>
                                <tr>
                                    <th>N° Compra</th>
                                    <th>Proveedor</th>
                                    <th>Fecha</th>
                                    <th>Total (S/.)</th>
                                    <th>Estado</th>
                                    <th class="text-center">Acciones</th>
                                </tr>
                            </thead>
                            <tbody>
                                <tr>
                                    <td>COM-001</td>
                                    <td>Distribuidora Acuática SAC</td>
                                    <td>16/07/2026</td>
                                    <td>2,480.00</td>
                                    <td><span class="badge bg-confirmado">Pagado</span></td>
                                    <td class="text-center">
                                        <div class="acciones-tabla justify-content-center">
                                            <button class="btn-icono ver"><i class="fas fa-eye"></i></button>
                                            <button class="btn-icono editar"><i class="fas fa-pen"></i></button>
                                            <button class="btn-icono eliminar"><i class="fas fa-trash"></i></button>
                                        </div>
                                    </td>
                                </tr>
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>

            <!-- SECCIÓN PROVEEDORES -->
            <div class="tab-pane fade" id="contenido-proveedores">
                <div class="seccion-gestion">
                    <div class="cabecera-seccion">
                        <h3><i class="fas fa-building"></i> Lista de Proveedores</h3>
                        <button class="btn btn-agregar-verde" data-bs-toggle="modal" data-bs-target="#modalNuevoProveedor">
                            <i class="fas fa-plus me-1"></i> Nuevo Proveedor
                        </button>
                    </div>

                    <div class="tarjeta-lista">
                        <div class="input-group mb-3" style="max-width: 320px;">
                            <input type="text" class="form-control" placeholder="Buscar proveedor...">
                            <span class="input-group-text"><i class="fas fa-search"></i></span>
                        </div>

                        <table class="tabla-simple">
                            <thead class="verde">
                                <tr>
                                    <th>RUC / DNI</th>
                                    <th>Razón Social / Nombre</th>
                                    <th>Contacto</th>
                                    <th>Teléfono</th>
                                    <th>Ciudad</th>
                                    <th class="text-center">Acciones</th>
                                </tr>
                            </thead>
                            <tbody>
                                <tr>
                                    <td>20548796321</td>
                                    <td>Distribuidora Acuática SAC</td>
                                    <td>Carlos Mendoza</td>
                                    <td>987 654 321</td>
                                    <td>Lima</td>
                                    <td class="text-center">
                                        <div class="acciones-tabla justify-content-center">
                                            <button class="btn-icono ver"><i class="fas fa-eye"></i></button>
                                            <button class="btn-icono editar"><i class="fas fa-pen"></i></button>
                                            <button class="btn-icono eliminar"><i class="fas fa-trash"></i></button>
                                        </div>
                                    </td>
                                </tr>
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>

        </div>
    </main>
</div>

<!-- MODAL NUEVA COMPRA -->
<div class="modal fade" id="modalNuevaCompra" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-lg">
        <div class="modal-content">
            <div class="modal-header cabecera-modal">
                <h5 class="modal-title">Registrar Nueva Compra</h5>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Cerrar"></button>
            </div>
            <form action="{{ route('guardar_compra') }}" method="POST">
                @csrf
                <div class="modal-body">
                    <div class="row g-3">
                        <div class="col-md-6 campo-form">
                            <label>Proveedor</label>
                            <select name="proveedor_id" class="form-select" required>
                                <option value="">Seleccione un proveedor</option>
                            </select>
                        </div>
                        <div class="col-md-6 campo-form">
                            <label>Fecha de Compra</label>
                            <input type="date" name="fecha_compra" class="form-control" required>
                        </div>
                        <div class="col-12 campo-form">
                            <label>Detalle de Productos</label>
                            <textarea name="detalle" class="form-control" rows="3" placeholder="Ej: Alimento Truchas 25kg x20 sacos, Acondicionador x15 unidades"></textarea>
                        </div>
                        <div class="col-md-6 campo-form">
                            <label>Total (S/.)</label>
                            <input type="number" name="total" step="0.01" class="form-control" required>
                        </div>
                        <div class="col-md-6 campo-form">
                            <label>Estado de Pago</label>
                            <select name="estado_pago" class="form-select">
                                <option>Pendiente de Pago</option>
                                <option>Parcial</option>
                                <option>Pagado</option>
                            </select>
                        </div>
                    </div>
                </div>
                <div class="modal-footer pie-modal">
                    <button type="button" class="btn btn-cancelar" data-bs-dismiss="modal">Cancelar</button>
                    <button type="submit" class="btn btn-guardar">Guardar Compra</button>
                </div>
            </form>
        </div>
    </div>
</div>

<!-- MODAL NUEVO PROVEEDOR -->
<div class="modal fade" id="modalNuevoProveedor" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-lg">
        <div class="modal-content">
            <div class="modal-header cabecera-modal verde">
                <h5 class="modal-title">Registrar Nuevo Proveedor</h5>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Cerrar"></button>
            </div>
            <form action="{{ route('guardar_proveedor') }}" method="POST">
                @csrf
                <div class="modal-body">
                    <div class="row g-3">
                        <div class="col-md-6 campo-form">
                            <label>RUC / DNI</label>
                            <input type="text" name="ruc_dni" class="form-control" required maxlength="11">
                        </div>
                        <div class="col-md-6 campo-form">
                            <label>Razón Social / Nombre Completo</label>
                            <input type="text" name="razon_social" class="form-control" required>
                        </div>
                        <div class="col-md-6 campo-form">
                            <label>Nombre de Contacto</label>
                            <input type="text" name="contacto" class="form-control">
                        </div>
                        <div class="col-md-6 campo-form">
                            <label>Teléfono / Celular</label>
                            <input type="text" name="telefono" class="form-control" required>
                        </div>
                        <div class="col-md-6 campo-form">
                            <label>Correo Electrónico</label>
                            <input type="email" name="correo" class="form-control">
                        </div>
                        <div class="col-md-6 campo-form">
                            <label>Ciudad / Dirección</label>
                            <input type="text" name="direccion" class="form-control">
                        </div>
                        <div class="col-12 campo-form">
                            <label>Observaciones</label>
                            <textarea name="observaciones" class="form-control" rows="2" placeholder="Productos que suministra, condiciones, etc."></textarea>
                        </div>
                    </div>
                </div>
                <div class="modal-footer pie-modal">
                    <button type="button" class="btn btn-cancelar" data-bs-dismiss="modal">Cancelar</button>
                    <button type="submit" class="btn btn-finalizar">Guardar Proveedor</button>
                </div>
            </form>
        </div>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>