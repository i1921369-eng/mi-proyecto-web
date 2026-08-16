<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Panel de Administración</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">

    
    <link rel="stylesheet" href="{{ asset('css/panel_control.css') }}">
</head>
<body>

<!-- BARRA SUPERIOR -->
<header class="barra-superior">
    <div class="titulo-panel">
        <i class="fas fa-chart-line"></i> Panel de Control
    </div>
    <div class="acciones-usuario">
        <span class="bienvenida">Bienvenido, <strong>Josué</strong></span>

       
        <a href="{{ route('inicio') }}" class="btn btn-light btn-sm mx-1">
            <i class="fas fa-store"></i> Ir a la Tienda
        </a>
        <a href="{{ route('cerrar_sesion') }}" class="btn btn-naranja btn-sm">
            <i class="fas fa-sign-out-alt"></i> Cerrar Sesión
        </a>
    </div>
</header>

<div class="contenedor-principal">
    <!-- MENÚ LATERAL IZQUIERDO -->
    <aside class="menu-lateral">
        <nav class="navegacion">
            <a href="{{ route('panel_control') }}" class="item-menu activo">
                <i class="fas fa-home"></i> Inicio
            </a>
            <a href="{{ route('gestion_productos') }}" class="item-menu">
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

    <!-- CONTENIDO PRINCIPAL + RESUMEN -->
    <main class="contenido-central">
        <div class="fila-tarjetas">
            <div class="tarjeta resumen-1">
                <i class="fas fa-boxes"></i>
                <h3>Productos</h3>
                <!--  Aquí después pondrás los datos dinámicos -->
                <p>{{ $total_productos ?? '0' }} registrados</p>
            </div>
            <div class="tarjeta resumen-2">
                <i class="fas fa-receipt"></i>
                <h3>Pedidos</h3>
                <p>{{ $pedidos_pendientes ?? '0' }} pendientes</p>
            </div>
            <div class="tarjeta resumen-3">
                <i class="fas fa-user-check"></i>
                <h3>Clientes</h3>
                <p>{{ $clientes_activos ?? '0' }} activos</p>
            </div>
            <div class="tarjeta resumen-4">
                <i class="fas fa-dollar-sign"></i>
                <h3>Ventas del mes</h3>
                <p>S/ {{ $ventas_mes ?? '0.00' }}</p>
            </div>
        </div>

        <!-- SECCIÓN RESUMEN GENERAL DEL SISTEMA -->
        <section class="resumen-sistema">
            <h2><i class="fas fa-chart-pie"></i> Resumen General del Sistema</h2>
            <div class="contenido-resumen">
                <div class="grupo-info">
                    <h5>Estado del Sistema</h5>
                    <p class="texto-exito"><i class="fas fa-check-circle"></i> Funcionando correctamente</p>
                    <p>Última actualización: Hoy {{ date('h:i A') }}</p>
                </div>
                <div class="grupo-info">
                    <h5>Movimientos Recientes</h5>
                    <ul>
                        <li> Compra a proveedor confirmada</li>
                        <li> Nuevo cliente registrado</li>
                        <li> Nuevo producto agregado</li>
                        <li> Pedido completado</li>
                    </ul>
                </div>
                <div class="grupo-info">
                    <h5>Alertas</h5>
                    <p class="texto-alerta"><i class="fas fa-exclamation-triangle"></i> 3 productos con stock bajo</p>
                    <p class="texto-info"><i class="fas fa-info-circle"></i> 0 novedades de seguridad</p>
                </div>
            </div>
        </section>
    </main>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>