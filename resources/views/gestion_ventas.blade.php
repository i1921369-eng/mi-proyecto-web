<!-- resources/views/gestion_ventas.blade.php -->
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Pedidos y Ventas - Sistema Administrativo</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link rel="stylesheet" href="{{ asset('css/gestion_ventas.css') }}">
</head>
<body>

<!-- BARRA SUPERIOR -->
<header class="barra-superior">
    <a href="{{ route('panel_control') }}" class="btn-volver">
        <i class="fas fa-arrow-left"></i>
    </a>
    <div class="titulo-panel">
        <i class="fas fa-exchange-alt"></i>
        Gestión de Pedidos y Ventas
    </div>
    <div class="acciones-usuario">
        <span class="bienvenida">Bienvenido, {{ Auth::user()->name ?? 'Usuario' }}</span>
        <a href="{{ route('inicio') }}" class="btn btn-sm btn-light">Ir a la Tienda</a>
        <form action="{{ route('cerrar_sesion') }}" method="POST" class="d-inline">
            @csrf
            <button type="submit" class="btn btn-sm btn-naranja">Cerrar Sesión</button>
        </form>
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
            <a href="{{ route('gestion_ventas') }}" class="item-menu activo">
                <i class="fas fa-shopping-basket"></i> Pedidos y Ventas
            </a>
            <a href="{{ route('gestion_compras') }}" class="item-menu">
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
                <button class="nav-link active" id="tab-pedidos" data-bs-toggle="tab" data-bs-target="#contenido-pedidos">
                    <i class="fas fa-shopping-cart me-1"></i> Pedidos
                </button>
            </li>
            <li class="nav-item" role="presentation">
                <button class="nav-link" id="tab-ventas" data-bs-toggle="tab" data-bs-target="#contenido-ventas">
                    <i class="fas fa-cash-register me-1"></i> Ventas
                </button>
            </li>
        </ul>

        <div class="tab-content">

            <!-- SECCIÓN PEDIDOS -->
            <div class="tab-pane fade show active" id="contenido-pedidos">
                <div class="seccion-gestion">
                    <div class="cabecera-seccion">
                        <h3><i class="fas fa-list-alt"></i> Lista de Pedidos Registrados</h3>
                        <button class="btn btn-agregar-sm" data-bs-toggle="modal" data-bs-target="#modalNuevoPedido">
                            <i class="fas fa-plus me-1"></i> Nuevo Pedido
                        </button>
                    </div>

                    <div class="tarjeta-lista">
                        <div class="input-group mb-3" style="max-width: 320px;">
                            <input type="text" class="form-control" placeholder="Buscar pedido...">
                            <span class="input-group-text"><i class="fas fa-search"></i></span>
                        </div>

                        <table class="tabla-simple">
                            <thead>
                                <tr>
                                    <th>N° Pedido</th>
                                    <th>Cliente</th>
                                    <th>Fecha</th>
                                    <th>Total (S/.)</th>
                                    <th>Estado</th>
                                    <th class="text-center">Acciones</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach($pedidos ?? [] as $pedido)
                                <tr>
                                    <td>{{ $pedido->numero_pedido }}</td>
                                    <td>{{ $pedido->cliente_nombre }}</td>
                                    <td>{{ \Carbon\Carbon::parse($pedido->fecha)->format('d/m/Y') }}</td>
                                    <td>{{ number_format($pedido->total, 2) }}</td>
                                    <td><span class="badge bg-pendiente">{{ $pedido->estado }}</span></td>
                                    <td class="text-center">
                                        <div class="acciones-tabla justify-content-center">
                                            <button class="btn-icono ver"><i class="fas fa-eye"></i></button>
                                            <button class="btn-icono editar"><i class="fas fa-pen"></i></button>
                                            <button class="btn-icono eliminar"><i class="fas fa-trash"></i></button>
                                        </div>
                                    </td>
                                </tr>
                                @endforeach
                                {{-- Fila de ejemplo si no hay datos --}}
                                @if(empty($pedidos))
                                <tr>
                                    <td>PED-001</td>
                                    <td>Juan Pérez Quispe</td>
                                    <td>16/07/2026</td>
                                    <td>185.50</td>
                                    <td><span class="badge bg-pendiente">Pendiente</span></td>
                                    <td class="text-center">
                                        <div class="acciones-tabla justify-content-center">
                                            <button class="btn-icono ver"><i class="fas fa-eye"></i></button>
                                            <button class="btn-icono editar"><i class="fas fa-pen"></i></button>
                                            <button class="btn-icono eliminar"><i class="fas fa-trash"></i></button>
                                        </div>
                                    </td>
                                </tr>
                                @endif
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>

            <!-- SECCIÓN VENTAS -->
            <div class="tab-pane fade" id="contenido-ventas">
                <div class="seccion-gestion">
                    <div class="cabecera-seccion">
                        <h3><i class="fas fa-receipt"></i> Lista de Ventas Realizadas</h3>
                        <button class="btn btn-agregar-verde" data-bs-toggle="modal" data-bs-target="#modalNuevaVenta">
                            <i class="fas fa-plus me-1"></i> Nueva Venta
                        </button>
                    </div>

                    <div class="tarjeta-lista">
                        <div class="input-group mb-3" style="max-width: 320px;">
                            <input type="text" class="form-control" placeholder="Buscar venta...">
                            <span class="input-group-text"><i class="fas fa-search"></i></span>
                        </div>

                        <table class="tabla-simple">
                            <thead class="verde">
                                <tr>
                                    <th>N° Venta</th>
                                    <th>Cliente</th>
                                    <th>Fecha y Hora</th>
                                    <th>Productos</th>
                                    <th>Total (S/.)</th>
                                    <th>Método Pago</th>
                                    <th class="text-center">Acciones</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach($ventas ?? [] as $venta)
                                <tr>
                                    <td>{{ $venta->numero_venta }}</td>
                                    <td>{{ $venta->cliente_nombre }}</td>
                                    <td>{{ \Carbon\Carbon::parse($venta->fecha)->format('d/m/Y H:i') }}</td>
                                    <td>{{ $venta->detalle_productos }}</td>
                                    <td>{{ number_format($venta->total, 2) }}</td>
                                    <td><span class="badge bg-pago">{{ $venta->metodo_pago }}</span></td>
                                    <td class="text-center">
                                        <div class="acciones-tabla justify-content-center">
                                            <button class="btn-icono ver"><i class="fas fa-file-pdf"></i></button>
                                            <button class="btn-icono eliminar"><i class="fas fa-trash"></i></button>
                                        </div>
                                    </td>
                                </tr>
                                @endforeach
                                {{-- Fila de ejemplo si no hay datos --}}
                                @if(empty($ventas))
                                <tr>
                                    <td>VEN-001</td>
                                    <td>María López Chávez</td>
                                    <td>16/07/2026 10:30</td>
                                    <td>Alimento Peces 1kg x3</td>
                                    <td>127.50</td>
                                    <td><span class="badge bg-pago">Yape</span></td>
                                    <td class="text-center">
                                        <div class="acciones-tabla justify-content-center">
                                            <button class="btn-icono ver"><i class="fas fa-file-pdf"></i></button>
                                            <button class="btn-icono eliminar"><i class="fas fa-trash"></i></button>
                                        </div>
                                    </td>
                                </tr>
                                @endif
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>

        </div>
    </main>
</div>

<!-- MODAL NUEVO PEDIDO -->
<div class="modal fade" id="modalNuevoPedido" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-lg">
        <div class="modal-content">
            <div class="modal-header cabecera-modal">
                <h5 class="modal-title">Registrar Nuevo Pedido</h5>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Cerrar"></button>
            </div>
            <form action="{{ route('guardar_pedido') }}" method="POST">
                @csrf
                <div class="modal-body">
                    <div class="row g-3">
                        <div class="col-md-6 campo-form">
                            <label>Cliente</label>
                            <select name="cliente_id" class="form-select" required>
                                <option value="">Seleccione un cliente</option>
                                {{-- Aquí se llenarán dinámicamente desde la base de datos --}}
                                @foreach($clientes ?? [] as $cliente)
                                    <option value="{{ $cliente->id }}">{{ $cliente->nombre }}</option>
                                @endforeach
                            </select>
                        </div>
                        <div class="col-md-6 campo-form">
                            <label>Fecha del Pedido</label>
                            <input type="date" name="fecha" class="form-control" required>
                        </div>
                        <div class="col-md-6 campo-form">
                            <label>Estado</label>
                            <select name="estado" class="form-select">
                                <option>Pendiente</option>
                                <option>Confirmado</option>
                                <option>Enviado</option>
                                <option>Entregado</option>
                                <option>Anulado</option>
                            </select>
                        </div>
                        <div class="col-md-6 campo-form">
                            <label>Total a Pagar (S/.)</label>
                            <input type="number" name="total" step="0.01" class="form-control" required>
                        </div>
                        <div class="col-12 campo-form">
                            <label>Observaciones</label>
                            <textarea name="observaciones" class="form-control" rows="3" placeholder="Notas adicionales..."></textarea>
                        </div>
                    </div>
                </div>
                <div class="modal-footer pie-modal">
                    <button type="button" class="btn btn-cancelar" data-bs-dismiss="modal">Cancelar</button>
                    <button type="submit" class="btn btn-guardar">Guardar Pedido</button>
                </div>
            </form>
        </div>
    </div>
</div>

<!-- MODAL NUEVA VENTA -->
<div class="modal fade" id="modalNuevaVenta" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-lg">
        <div class="modal-content">
            <div class="modal-header cabecera-modal verde">
                <h5 class="modal-title">Registrar Nueva Venta</h5>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Cerrar"></button>
            </div>
            <form action="{{ route('guardar_venta') }}" method="POST">
                @csrf
                <div class="modal-body">
                    <div class="row g-3">
                        <div class="col-md-6 campo-form">
                            <label>Cliente</label>
                            <select name="cliente_id" class="form-select" required>
                                <option value="">Seleccione un cliente</option>
                                @foreach($clientes ?? [] as $cliente)
                                    <option value="{{ $cliente->id }}">{{ $cliente->nombre }}</option>
                                @endforeach
                            </select>
                        </div>
                        <div class="col-md-6 campo-form">
                            <label>Método de Pago</label>
                            <select name="metodo_pago" class="form-select" required>
                                <option>Efectivo</option>
                                <option>Tarjeta de Crédito/Débito</option>
                                <option>Yape / Plin</option>
                                <option>Transferencia Bancaria</option>
                            </select>
                        </div>
                        <div class="col-12 campo-form">
                            <label>Detalle de Productos</label>
                            <textarea name="detalle_productos" class="form-control" rows="3" placeholder="Ej: Alimento Truchas 2kg x2, Acondicionador x1"></textarea>
                        </div>
                        <div class="col-md-6 campo-form">
                            <label>Total (S/.)</label>
                            <input type="number" name="total" step="0.01" class="form-control" required>
                        </div>
                    </div>
                </div>
                <div class="modal-footer pie-modal">
                    <button type="button" class="btn btn-cancelar" data-bs-dismiss="modal">Cancelar</button>
                    <button type="submit" class="btn btn-finalizar">Finalizar Venta</button>
                </div>
            </form>
        </div>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>