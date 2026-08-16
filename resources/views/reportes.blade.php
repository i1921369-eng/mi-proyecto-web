<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Reportes - Sistema Administrativo</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">

    <link rel="stylesheet" href="{{ asset('css/reportes.css') }}">
</head>
<body>

<!-- BARRA SUPERIOR -->
<header class="barra-superior">
    <a href="{{ route('panel_control') }}" class="btn-volver">
        <i class="fas fa-arrow-left"></i>
    </a>
    <div class="titulo-panel">
        <i class="fas fa-chart-pie"></i> Reportes
    </div>
    <div class="acciones-usuario">
        <span class="bienvenida">Bienvenido, Josué</span>
        <a href="{{ route('inicio') }}" class="btn btn-sm btn-light">
            <i class="fas fa-store me-1"></i> Ir a la Tienda
        </a>
        <a href="{{ route('cerrar_sesion') }}" class="btn btn-sm btn-naranja">
            <i class="fas fa-sign-out-alt me-1"></i> Cerrar Sesión
        </a>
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
            <a href="{{ route('gestion_usuarios') }}" class="item-menu">
                <i class="fas fa-users"></i> Clientes y Personal
            </a>
            <a href="{{ route('reportes') }}" class="item-menu activo">
                <i class="fas fa-chart-pie"></i> Reportes
            </a>
        </nav>
    </aside>

    <!-- CONTENIDO CENTRAL -->
    <main class="contenido-central">

        <!--  FILTROS -->
        <div class="card p-4 mb-4 shadow-sm">
            <h5 class="mb-3"><i class="fas fa-filter"></i> Filtros para Generar Reportes</h5>

            <!-- Selección de tipo de reporte -->
            <div class="row g-3 mb-3">
                <div class="col-md-4">
                    <label class="form-label">Tipo de Reporte</label>
                    <select class="form-select" id="tipo_reporte">
                        <option value="">-- Seleccionar Reporte --</option>
                        <option value="ventas">Reporte de Ventas</option>
                        <option value="pedidos">Reporte de Pedidos</option>
                        <option value="inventario">Reporte de Inventario</option>
                        <option value="compras">Reporte de Compras</option>
                        <option value="clientes">Reporte de Clientes</option>
                    </select>
                </div>
            </div>

            <!-- Filtros comunes: Fechas -->
            <div class="row g-3 mb-3">
                <div class="col-md-3">
                    <label class="form-label">Fecha Inicio</label>
                    <input type="date" class="form-control" id="fecha_inicio" name="fecha_inicio">
                </div>
                <div class="col-md-3">
                    <label class="form-label">Fecha Fin</label>
                    <input type="date" class="form-control" id="fecha_fin" name="fecha_fin">
                </div>

                <!-- Búsqueda general -->
                <div class="col-md-6">
                    <label class="form-label">Buscar</label>
                    <input type="text" class="form-control" id="buscar" name="buscar" 
                           placeholder="N° documento, nombre, DNI, guía, código...">
                </div>
            </div>

            <!-- Filtros dinámicos según reporte -->
            <div id="filtros_dinamicos" class="row g-3 mb-3"></div>

            <!-- Botones de acción -->
            <div class="d-flex gap-2">
                <button type="button" class="btn btn-primary" id="btn_buscar">
                    <i class="fas fa-search"></i> Aplicar Filtros
                </button>
                <button type="button" class="btn btn-secondary" id="btn_limpiar">
                    <i class="fas fa-eraser"></i> Limpiar
                </button>
            </div>
        </div>

        <!-- TARJETAS DE REPORTES CON BOTONES AJUSTADOS -->
        <div class="cabecera-seccion mt-4 mb-3">
            <h3><i class="fas fa-file-alt"></i> Generar Reportes</h3>
        </div>

        <div class="row g-4">
            <!-- REPORTE VENTAS -->
            <div class="col-md-6 col-lg-4">
                <div class="tarjeta-reporte h-100">
                    <div class="icono-reporte verde">
                        <i class="fas fa-cash-register"></i>
                    </div>
                    <h5>Reporte de Ventas</h5>
                    <p>Total vendido, productos más vendidos y métodos de pago.</p>
                    <div class="d-flex justify-content-between gap-2 mt-3 flex-wrap">
                        <button class="btn btn-primary btn-sm btn-ver-reporte" data-reporte="ventas">
                            <i class="fas fa-eye"></i> Ver Reporte
                        </button>
                        <div class="gap-2 d-flex">
                            <button class="btn btn-danger btn-sm btn-pdf" data-reporte="ventas" disabled>
                                <i class="fas fa-file-pdf"></i> PDF
                            </button>
                            <button class="btn btn-success btn-sm btn-excel" data-reporte="ventas" disabled>
                                <i class="fas fa-file-excel"></i> Excel
                            </button>
                        </div>
                    </div>
                </div>
            </div>

            <!-- REPORTE PEDIDOS -->
            <div class="col-md-6 col-lg-4">
                <div class="tarjeta-reporte h-100">
                    <div class="icono-reporte naranja">
                        <i class="fas fa-shopping-cart"></i>
                    </div>
                    <h5>Reporte de Pedidos</h5>
                    <p>Estado de pedidos, tiempos de entrega y clientes frecuentes.</p>
                    <div class="d-flex justify-content-between gap-2 mt-3 flex-wrap">
                        <button class="btn btn-primary btn-sm btn-ver-reporte" data-reporte="pedidos">
                            <i class="fas fa-eye"></i> Ver Reporte
                        </button>
                        <div class="gap-2 d-flex">
                            <button class="btn btn-danger btn-sm btn-pdf" data-reporte="pedidos" disabled>
                                <i class="fas fa-file-pdf"></i> PDF
                            </button>
                            <button class="btn btn-success btn-sm btn-excel" data-reporte="pedidos" disabled>
                                <i class="fas fa-file-excel"></i> Excel
                            </button>
                        </div>
                    </div>
                </div>
            </div>

            <!-- REPORTE INVENTARIO -->
            <div class="col-md-6 col-lg-4">
                <div class="tarjeta-reporte h-100">
                    <div class="icono-reporte celeste">
                        <i class="fas fa-warehouse"></i>
                    </div>
                    <h5>Reporte de Inventario</h5>
                    <p>Stock actual, productos con bajo stock y movimientos.</p>
                    <div class="d-flex justify-content-between gap-2 mt-3 flex-wrap">
                        <button class="btn btn-primary btn-sm btn-ver-reporte" data-reporte="inventario">
                            <i class="fas fa-eye"></i> Ver Reporte
                        </button>
                        <div class="gap-2 d-flex">
                            <button class="btn btn-danger btn-sm btn-pdf" data-reporte="inventario" disabled>
                                <i class="fas fa-file-pdf"></i> PDF
                            </button>
                            <button class="btn btn-success btn-sm btn-excel" data-reporte="inventario" disabled>
                                <i class="fas fa-file-excel"></i> Excel
                            </button>
                        </div>
                    </div>
                </div>
            </div>

            <!-- REPORTE CLIENTES -->
            <div class="col-md-6 col-lg-4">
                <div class="tarjeta-reporte h-100">
                    <div class="icono-reporte morado">
                        <i class="fas fa-user-friends"></i>
                    </div>
                    <h5>Reporte de Clientes</h5>
                    <p>Registro de clientes, compras realizadas y actividad.</p>
                    <div class="d-flex justify-content-between gap-2 mt-3 flex-wrap">
                        <button class="btn btn-primary btn-sm btn-ver-reporte" data-reporte="clientes">
                            <i class="fas fa-eye"></i> Ver Reporte
                        </button>
                        <div class="gap-2 d-flex">
                            <button class="btn btn-danger btn-sm btn-pdf" data-reporte="clientes" disabled>
                                <i class="fas fa-file-pdf"></i> PDF
                            </button>
                            <button class="btn btn-success btn-sm btn-excel" data-reporte="clientes" disabled>
                                <i class="fas fa-file-excel"></i> Excel
                            </button>
                        </div>
                    </div>
                </div>
            </div>

            <!-- REPORTE COMPRAS -->
            <div class="col-md-6 col-lg-4">
                <div class="tarjeta-reporte h-100">
                    <div class="icono-reporte rojo">
                        <i class="fas fa-truck-loading"></i>
                    </div>
                    <h5>Reporte de Compras</h5>
                    <p>Proveedores, productos adquiridos y gastos totales.</p>
                    <div class="d-flex justify-content-between gap-2 mt-3 flex-wrap">
                        <button class="btn btn-primary btn-sm btn-ver-reporte" data-reporte="compras">
                            <i class="fas fa-eye"></i> Ver Reporte
                        </button>
                        <div class="gap-2 d-flex">
                            <button class="btn btn-danger btn-sm btn-pdf" data-reporte="compras" disabled>
                                <i class="fas fa-file-pdf"></i> PDF
                            </button>
                            <button class="btn btn-success btn-sm btn-excel" data-reporte="compras" disabled>
                                <i class="fas fa-file-excel"></i> Excel
                            </button>
                        </div>
                    </div>
                </div>
            </div>

            <!-- REPORTE GENERAL -->
            <div class="col-md-6 col-lg-4">
                <div class="tarjeta-reporte h-100">
                    <div class="icono-reporte gris">
                        <i class="fas fa-chart-line"></i>
                    </div>
                    <h5>Reporte General</h5>
                    <p>Resumen completo de toda la gestión del sistema.</p>
                    <div class="d-flex justify-content-between gap-2 mt-3 flex-wrap">
                        <button class="btn btn-primary btn-sm btn-ver-reporte" data-reporte="general">
                            <i class="fas fa-eye"></i> Ver Reporte
                        </button>
                        <div class="gap-2 d-flex">
                            <button class="btn btn-danger btn-sm btn-pdf" data-reporte="general" disabled>
                                <i class="fas fa-file-pdf"></i> PDF
                            </button>
                            <button class="btn btn-success btn-sm btn-excel" data-reporte="general" disabled>
                                <i class="fas fa-file-excel"></i> Excel
                            </button>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- CONTENEDOR PARA VER EL REPORTE EN PANTALLA -->
        <div id="contenedor_reporte" class="card p-4 mt-4 shadow-sm d-none">
            <h5 class="mb-3"><i class="fas fa-table"></i> Resultado del Reporte</h5>
            <div id="contenido_reporte">
                <!-- Aquí se cargará la tabla/datos del reporte vía JS -->
                <p class="text-muted">Seleccione un reporte y haga clic en "Ver Reporte" para ver los datos aquí.</p>
            </div>
        </div>

    </main>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>

</body>
</html>