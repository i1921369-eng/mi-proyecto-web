<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Catálogo de Productos - QARAY</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-QWTKZyjpPEjISv5WaRU9OFeRpok6YctnYmDr5pNlyT2bRjXh0JMhjY6hW+ALEwIH" crossorigin="anonymous">

    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    
    <link rel="stylesheet" href="{{ asset('css/cliente/catalogo.css') }}">
</head>
<body>

<!-- ENCABEZADO PRINCIPAL -->
<header class="encabezado navbar navbar-expand-lg fixed-top">
    <div class="container d-flex align-items-center justify-content-between">
        <!-- Logo -->
        <a href="{{ route('cliente.inicio') }}" class="logo d-flex align-items-center">
            <img src="{{ asset('imagenes/logo1.png') }}" alt="Logo QARAY" class="me-2" style="height: 50px;">
            <span class="fw-bold text-white fs-4">QARAY</span>
        </a>

        <!-- Botón móvil -->
        <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav" aria-controls="navbarNav" aria-expanded="false" aria-label="Toggle navigation">
            <span class="navbar-toggler-icon"></span>
        </button>

        <!-- Menú -->
        <div class="collapse navbar-collapse" id="navbarNav">
            <ul class="navbar-nav mx-auto align-items-center gap-3">
                <li class="nav-item">
                    <a href="{{ route('cliente.inicio') }}" class="nav-link">Inicio</a>
                </li>
                <li class="nav-item">
                    <a href="{{ route('cliente.nosotros') }}" class="nav-link">Nosotros</a>
                </li>
                <li class="nav-item">
                    <a href="{{ route('cliente.contacto') }}" class="nav-link">Contacto</a>
                </li>
                <!-- Buscador centrado -->
                <li class="nav-item buscador-nav mx-auto">
                    <form id="formBuscar" class="d-flex">
                        <input type="text" id="busqueda" class="form-control me-2" placeholder="Buscar producto...">
                        <button type="submit" class="btn btn-buscar"><i class="fas fa-search"></i></button>
                    </form>
                </li>
            </ul>

            <!-- Acciones derecha -->
            <div class="d-flex align-items-center gap-3">
                <!-- Carrito SIEMPRE visible -->
                <a href="{{ route('cliente.carrito') }}" class="nav-link position-relative">
                    <i class="fas fa-shopping-cart fa-lg"></i>
                    <span class="position-absolute top-0 start-100 translate-middle badge rounded-pill bg-danger">0</span>
                </a>

                @auth
                    <a href="{{ route('cliente.mi_cuenta') }}" class="nav-link">
                        <i class="fas fa-user me-1"></i> Mi Cuenta
                    </a>
                    <a href="{{ route('cliente.mis_pedidos') }}" class="nav-link">
                        <i class="fas fa-list-alt me-1"></i> Mis Pedidos
                    </a>
                    <form action="{{ route('logout') }}" method="POST" class="d-inline">
                        @csrf
                        <button type="submit" class="nav-link btn p-0" onclick="return confirm('¿Cerrar sesión?')">
                            <i class="fas fa-sign-out-alt me-1"></i> Salir
                        </button>
                    </form>
                @else
                    <!-- Botón que abre el modal de login (Bootstrap nativo) -->
                    <button class="nav-link btn p-0" data-bs-toggle="modal" data-bs-target="#modalLogin">
                        <i class="fas fa-sign-in-alt me-1"></i> Iniciar Sesión
                    </button>
                @endauth
            </div>
        </div>
    </div>
</header>

<!--  CONTENIDO PRINCIPAL -->
<main class="main-content mt-5 pt-4">
    <div class="container">
        <h2 class="titulo-catalogo text-center mb-4">Nuestro Catálogo de Productos</h2>

        <div class="row g-4">
            <!--  COLUMNA IZQUIERDA: CATEGORÍAS -->
            <div class="col-lg-3 col-md-4">
                <div class="card shadow-sm h-100">
                    <div class="card-body">
                        <h5 class="card-title border-bottom pb-2 mb-3">Categorías</h5>
                        <ul class="list-unstyled">
                            <li class="mb-2"><a href="#" class="text-decoration-none text-dark"><i class="fas fa-fish me-2"></i>Inicio I</a></li>
                            <li class="mb-2"><a href="#" class="text-decoration-none text-dark"><i class="fas fa-fish me-2"></i>Inicio II</a></li>
                            <li class="mb-2"><a href="#" class="text-decoration-none text-dark"><i class="fas fa-fish me-2"></i>Crecimiento I</a></li>
                            <li class="mb-2"><a href="#" class="text-decoration-none text-dark"><i class="fas fa-fish me-2"></i>Crecimiento II</a></li>
                            <li class="mb-2"><a href="#" class="text-decoration-none text-dark"><i class="fas fa-fish me-2"></i>Engorde</a></li>
                            <li class="mb-2"><a href="#" class="text-decoration-none text-dark"><i class="fas fa-palette me-2"></i>Pigmento</a></li>
                        </ul>
                    </div>
                </div>
            </div>

            <!--  COLUMNA DERECHA: PRODUCTOS -->
            <div class="col-lg-9 col-md-8">
                <div class="row g-4">
                    <!-- Producto 1 -->
                    <div class="col-md-6 col-lg-4">
                        <div class="card h-100 shadow-sm">
                            <img src="{{ asset('imagenes/producto1.jpg') }}" class="card-img-top p-3" alt="Alimento Inicio - Alevines">
                            <div class="card-body d-flex flex-column">
                                <h5 class="card-title">Alimento Inicio - Alevines</h5>
                                <p class="card-text flex-grow-1">Partícula fina, alto contenido proteico para la primera etapa de desarrollo de la trucha.</p>
                                <div class="precio fw-bold text-naranja fs-5 mb-2">S/ 45.00</div>
                                <div class="d-flex gap-2 mt-2">
                                    <button class="btn btn-agregar-carrito w-50">
                                        <i class="fas fa-cart-plus me-1"></i> Agregar
                                    </button>
                                    <!-- Botón que abre el modal de detalle (Bootstrap nativo) -->
                                    <button class="btn btn-detalle w-50" 
                                            data-bs-toggle="modal" 
                                            data-bs-target="#modalDetalle1"
                                            data-bs-whatever="Alimento Inicio - Alevines">
                                        <i class="fas fa-eye me-1"></i> Ver Detalle
                                    </button>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Modal Detalle Producto 1 -->
                    <div class="modal fade" id="modalDetalle1" tabindex="-1" aria-labelledby="modalDetalleLabel1" aria-hidden="true">
                        <div class="modal-dialog modal-lg modal-dialog-centered">
                            <div class="modal-content border-0 shadow-lg">
                                <div class="modal-header cabecera-modal">
                                    <h5 class="modal-title" id="modalDetalleLabel1">Detalle: Alimento Inicio - Alevines</h5>
                                    <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Cerrar"></button>
                                </div>
                                <div class="modal-body p-4">
                                    <div class="row g-4">
                                        <div class="col-md-6">
                                            <img src="{{ asset('imagenes/producto1.jpg') }}" alt="Alimento Inicio - Alevines" class="img-fluid rounded shadow-sm">
                                        </div>
                                        <div class="col-md-6">
                                            <h4 class="text-morado mb-3">Alimento Inicio - Alevines</h4>
                                            <p class="text-muted mb-4">Partícula fina, alto contenido proteico para la primera etapa de desarrollo de la trucha. Formulado con ingredientes de alta digestibilidad para garantizar una tasa de supervivencia óptima en alevines.</p>
                                            <div class="precio fs-3 fw-bold text-naranja mb-4">Precio: S/ 45.00</div>
                                            <button class="btn btn-agregar-carrito w-100">
                                                <i class="fas fa-cart-plus me-2"></i> Agregar al Carrito
                                            </button>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Producto 2 -->
                    <div class="col-md-6 col-lg-4">
                        <div class="card h-100 shadow-sm">
                            <img src="{{ asset('imagenes/producto2.jpg') }}" class="card-img-top p-3" alt="Alimento Crecimiento - 3mm">
                            <div class="card-body d-flex flex-column">
                                <h5 class="card-title">Alimento Crecimiento - 3mm</h5>
                                <p class="card-text flex-grow-1">Equilibrio ideal de nutrientes para un crecimiento rápido y saludable en etapa intermedia.</p>
                                <div class="precio fw-bold text-naranja fs-5 mb-2">S/ 55.00</div>
                                <div class="d-flex gap-2 mt-2">
                                    <button class="btn btn-agregar-carrito w-50">
                                        <i class="fas fa-cart-plus me-1"></i> Agregar
                                    </button>
                                    <button class="btn btn-detalle w-50" data-bs-toggle="modal" data-bs-target="#modalDetalle2">
                                        <i class="fas fa-eye me-1"></i> Ver Detalle
                                    </button>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Modal Detalle Producto 2 -->
                    <div class="modal fade" id="modalDetalle2" tabindex="-1" aria-labelledby="modalDetalleLabel2" aria-hidden="true">
                        <div class="modal-dialog modal-lg modal-dialog-centered">
                            <div class="modal-content border-0 shadow-lg">
                                <div class="modal-header cabecera-modal">
                                    <h5 class="modal-title" id="modalDetalleLabel2">Detalle: Alimento Crecimiento - 3mm</h5>
                                    <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Cerrar"></button>
                                </div>
                                <div class="modal-body p-4">
                                    <div class="row g-4">
                                        <div class="col-md-6">
                                            <img src="{{ asset('imagenes/producto2.jpg') }}" alt="Alimento Crecimiento - 3mm" class="img-fluid rounded shadow-sm">
                                        </div>
                                        <div class="col-md-6">
                                            <h4 class="text-morado mb-3">Alimento Crecimiento - 3mm</h4>
                                            <p class="text-muted mb-4">Equilibrio ideal de proteínas, grasas y vitaminas para maximizar el crecimiento en la etapa intermedia de la trucha. Tamaño de partícula de 3mm ideal para peces de 5 a 15cm.</p>
                                            <div class="precio fs-3 fw-bold text-naranja mb-4">Precio: S/ 55.00</div>
                                            <button class="btn btn-agregar-carrito w-100">
                                                <i class="fas fa-cart-plus me-2"></i> Agregar al Carrito
                                            </button>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Producto 3 -->
                    <div class="col-md-6 col-lg-4">
                        <div class="card h-100 shadow-sm">
                            <img src="{{ asset('imagenes/producto3.jpg') }}" class="card-img-top p-3" alt="Alimento Engorda - 6mm">
                            <div class="card-body d-flex flex-column">
                                <h5 class="card-title">Alimento Engorda - 6mm</h5>
                                <p class="card-text flex-grow-1">Fórmula concentrada para maximizar el peso corporal y la calidad final del pescado.</p>
                                <div class="precio fw-bold text-naranja fs-5 mb-2">S/ 65.00</div>
                                <div class="d-flex gap-2 mt-2">
                                    <button class="btn btn-agregar-carrito w-50">
                                        <i class="fas fa-cart-plus me-1"></i> Agregar
                                    </button>
                                    <button class="btn btn-detalle w-50" data-bs-toggle="modal" data-bs-target="#modalDetalle3">
                                        <i class="fas fa-eye me-1"></i> Ver Detalle
                                    </button>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Modal Detalle Producto 3 -->
                    <div class="modal fade" id="modalDetalle3" tabindex="-1" aria-labelledby="modalDetalleLabel3" aria-hidden="true">
                        <div class="modal-dialog modal-lg modal-dialog-centered">
                            <div class="modal-content border-0 shadow-lg">
                                <div class="modal-header cabecera-modal">
                                    <h5 class="modal-title" id="modalDetalleLabel3">Detalle: Alimento Engorda - 6mm</h5>
                                    <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Cerrar"></button>
                                </div>
                                <div class="modal-body p-4">
                                    <div class="row g-4">
                                        <div class="col-md-6">
                                            <img src="{{ asset('imagenes/producto3.jpg') }}" alt="Alimento Engorda - 6mm" class="img-fluid rounded shadow-sm">
                                        </div>
                                        <div class="col-md-6">
                                            <h4 class="text-morado mb-3">Alimento Engorda - 6mm</h4>
                                            <p class="text-muted mb-4">Fórmula de alta energía diseñada para la etapa final de engorde. Maximiza la conversión alimenticia y mejora la calidad de la carne. Partícula de 6mm para truchas adultas.</p>
                                            <div class="precio fs-3 fw-bold text-naranja mb-4">Precio: S/ 65.00</div>
                                            <button class="btn btn-agregar-carrito w-100">
                                                <i class="fas fa-cart-plus me-2"></i> Agregar al Carrito
                                            </button>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Producto 4 -->
                    <div class="col-md-6 col-lg-4">
                        <div class="card h-100 shadow-sm">
                            <img src="{{ asset('imagenes/producto4.jpg') }}" class="card-img-top p-3" alt="Alimento Reproductores">
                            <div class="card-body d-flex flex-column">
                                <h5 class="card-title">Alimento Reproductores</h5>
                                <p class="card-text flex-grow-1">Enriquecido con vitaminas y minerales para mejorar la calidad de huevos y crías de trucha.</p>
                                <div class="precio fw-bold text-naranja fs-5 mb-2">S/ 60.00</div>
                                <div class="d-flex gap-2 mt-2">
                                    <button class="btn btn-agregar-carrito w-50">
                                        <i class="fas fa-cart-plus me-1"></i> Agregar
                                    </button>
                                    <button class="btn btn-detalle w-50" data-bs-toggle="modal" data-bs-target="#modalDetalle4">
                                        <i class="fas fa-eye me-1"></i> Ver Detalle
                                    </button>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Modal Detalle Producto 4 -->
                    <div class="modal fade" id="modalDetalle4" tabindex="-1" aria-labelledby="modalDetalleLabel4" aria-hidden="true">
                        <div class="modal-dialog modal-lg modal-dialog-centered">
                            <div class="modal-content border-0 shadow-lg">
                                <div class="modal-header cabecera-modal">
                                    <h5 class="modal-title" id="modalDetalleLabel4">Detalle: Alimento Reproductores</h5>
                                    <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Cerrar"></button>
                                </div>
                                <div class="modal-body p-4">
                                    <div class="row g-4">
                                        <div class="col-md-6">
                                            <img src="{{ asset('imagenes/producto4.jpg') }}" alt="Alimento Reproductores" class="img-fluid rounded shadow-sm">
                                        </div>
                                        <div class="col-md-6">
                                            <h4 class="text-morado mb-3">Alimento Reproductores</h4>
                                            <p class="text-muted mb-4">Fórmula especializada rica en ácidos grasos omega-3, vitaminas E y C, y minerales esenciales para optimizar la reproducción, la calidad de los huevos y la viabilidad de las crías.</p>
                                            <div class="precio fs-3 fw-bold text-naranja mb-4">Precio: S/ 60.00</div>
                                            <button class="btn btn-agregar-carrito w-100">
                                                <i class="fas fa-cart-plus me-2"></i> Agregar al Carrito
                                            </button>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Producto 5 -->
                    <div class="col-md-6 col-lg-4">
                        <div class="card h-100 shadow-sm">
                            <img src="{{ asset('imagenes/producto5.jpg') }}" class="card-img-top p-3" alt="Alimento Alto Rendimiento - 4mm">
                            <div class="card-body d-flex flex-column">
                                <h5 class="card-title">Alimento Alto Rendimiento - 4mm</h5>
                                <p class="card-text flex-grow-1">Mayor digestibilidad y conversión alimenticia superior para producción intensiva.</p>
                                <div class="precio fw-bold text-naranja fs-5 mb-2">S/ 58.00</div>
                                <div class="d-flex gap-2 mt-2">
                                    <button class="btn btn-agregar-carrito w-50">
                                        <i class="fas fa-cart-plus me-1"></i> Agregar
                                    </button>
                                    <button class="btn btn-detalle w-50" data-bs-toggle="modal" data-bs-target="#modalDetalle5">
                                        <i class="fas fa-eye me-1"></i> Ver Detalle
                                    </button>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Modal Detalle Producto 5 -->
                    <div class="modal fade" id="modalDetalle5" tabindex="-1" aria-labelledby="modalDetalleLabel5" aria-hidden="true">
                        <div class="modal-dialog modal-lg modal-dialog-centered">
                            <div class="modal-content border-0 shadow-lg">
                                <div class="modal-header cabecera-modal">
                                    <h5 class="modal-title" id="modalDetalleLabel5">Detalle: Alimento Alto Rendimiento - 4mm</h5>
                                    <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Cerrar"></button>
                                </div>
                                <div class="modal-body p-4">
                                    <div class="row g-4">
                                        <div class="col-md-6">
                                            <img src="{{ asset('imagenes/producto5.jpg') }}" alt="Alimento Alto Rendimiento - 4mm" class="img-fluid rounded shadow-sm">
                                        </div>
                                        <div class="col-md-6">
                                            <h4 class="text-morado mb-3">Alimento Alto Rendimiento - 4mm</h4>
                                            <p class="text-muted mb-4">Tecnología de extrusión avanzada que garantiza una digestibilidad superior del 95%. Diseñado para piscigranjas de producción intensiva que buscan maximizar la rentabilidad.</p>
                                            <div class="precio fs-3 fw-bold text-naranja mb-4">Precio: S/ 58.00</div>
                                            <button class="btn btn-agregar-carrito w-100">
                                                <i class="fas fa-cart-plus me-2"></i> Agregar al Carrito
                                            </button>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Producto 6 -->
                    <div class="col-md-6 col-lg-4">
                        <div class="card h-100 shadow-sm">
                            <img src="{{ asset('imagenes/producto6.jpg') }}" class="card-img-top p-3" alt="Saco Alimento Estándar - 25kg">
                            <div class="card-body d-flex flex-column">
                                <h5 class="card-title">Saco Alimento Estándar - 25kg</h5>
                                <p class="card-text flex-grow-1">Presentación económica en saco de 25kg para producción continua y gran volumen.</p>
                                <div class="precio fw-bold text-naranja fs-5 mb-2">S/ 145.00</div>
                                <div class="d-flex gap-2 mt-2">
                                    <button class="btn btn-agregar-carrito w-50">
                                        <i class="fas fa-cart-plus me-1"></i> Agregar
                                    </button>
                                    <button class="btn btn-detalle w-50" data-bs-toggle="modal" data-bs-target="#modalDetalle6">
                                        <i class="fas fa-eye me-1"></i> Ver Detalle
                                    </button>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Modal Detalle Producto 6 -->
                    <div class="modal fade" id="modalDetalle6" tabindex="-1" aria-labelledby="modalDetalleLabel6" aria-hidden="true">
                        <div class="modal-dialog modal-lg modal-dialog-centered">
                            <div class="modal-content border-0 shadow-lg">
                                <div class="modal-header cabecera-modal">
                                    <h5 class="modal-title" id="modalDetalleLabel6">Detalle: Saco Alimento Estándar - 25kg</h5>
                                    <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Cerrar"></button>
                                </div>
                                <div class="modal-body p-4">
                                    <div class="row g-4">
                                        <div class="col-md-6">
                                            <img src="{{ asset('imagenes/producto6.jpg') }}" alt="Saco Alimento Estándar - 25kg" class="img-fluid rounded shadow-sm">
                                        </div>
                                        <div class="col-md-6">
                                            <h4 class="text-morado mb-3">Saco Alimento Estándar - 25kg</h4>
                                            <p class="text-muted mb-4">Presentación económica y práctica en saco de papel de 25kg. Ideal para operaciones de producción continua y gran volumen. Garantiza frescura y conservación óptima del alimento.</p>
                                            <div class="precio fs-3 fw-bold text-naranja mb-4">Precio: S/ 145.00</div>
                                            <button class="btn btn-agregar-carrito w-100">
                                                <i class="fas fa-cart-plus me-2"></i> Agregar al Carrito
                                            </button>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</main>

<!-- PIE DE PÁGINA -->
<footer class="pie-pagina bg-oscuro text-white py-4 mt-5">
    <div class="container text-center">
        <p class="mb-2">&copy; 2026 QARAY - Todos los derechos reservados</p>
        <div>
            <a href="{{ route('cliente.contacto') }}" class="text-white me-3">Contacto</a>
            <a href="#" class="text-white me-3">Políticas de Privacidad</a>
            <a href="#" class="text-white">Ayuda</a>
        </div>
    </div>
</footer>

<!-- Modal Iniciar Sesión -->
<div class="modal fade" id="modalLogin" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content border-0 shadow-lg">
            <div class="modal-header cabecera-modal">
                <h5 class="modal-title"><i class="fas fa-sign-in-alt me-2"></i>Iniciar Sesión</h5>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Cerrar"></button>
            </div>
            <div class="modal-body p-4">
                <form>
                    <div class="mb-3">
                        <label class="form-label">Correo o Teléfono</label>
                        <input type="text" class="form-control" placeholder="tu@correo.com">
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Contraseña</label>
                        <input type="password" class="form-control" placeholder="Tu contraseña">
                    </div>
                    <button type="submit" class="btn btn-ver w-100 mb-3">Ingresar</button>
                    <p class="text-center mb-2">¿No tienes cuenta? 
                        <a href="#" data-bs-toggle="modal" data-bs-target="#modalRegistro" data-bs-dismiss="modal" class="text-morado fw-bold">Regístrate aquí</a>
                    </p>
                    <p class="text-center">¿Olvidaste tu contraseña? 
                        <a href="#" data-bs-toggle="modal" data-bs-target="#modalRecuperar" data-bs-dismiss="modal" class="text-morado fw-bold">Recupérala aquí</a>
                    </p>
                </form>
            </div>
        </div>
    </div>
</div>

<!-- Modal Registro -->
<div class="modal fade" id="modalRegistro" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content border-0 shadow-lg">
            <div class="modal-header cabecera-modal">
                <h5 class="modal-title"><i class="fas fa-user-plus me-2"></i>Crear Cuenta</h5>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Cerrar"></button>
            </div>
            <div class="modal-body p-4">
                <form>
                    <div class="mb-3">
                        <label class="form-label">Nombre completo</label>
                        <input type="text" class="form-control" placeholder="Tu nombre">
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Correo electrónico</label>
                        <input type="email" class="form-control" placeholder="tu@correo.com">
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Teléfono</label>
                        <input type="text" class="form-control" placeholder="Tu teléfono">
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Contraseña</label>
                        <input type="password" class="form-control" placeholder="Crea una contraseña">
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Repetir contraseña</label>
                        <input type="password" class="form-control" placeholder="Repite tu contraseña">
                    </div>
                    <button type="submit" class="btn btn-ver w-100 mb-3">Registrarme</button>
                    <p class="text-center">¿Ya tienes cuenta? 
                        <a href="#" data-bs-toggle="modal" data-bs-target="#modalLogin" data-bs-dismiss="modal" class="text-morado fw-bold">Inicia sesión aquí</a>
                    </p>
                </form>
            </div>
        </div>
    </div>
</div>

<!-- Modal Recuperar Contraseña -->
<div class="modal fade" id="modalRecuperar" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content border-0 shadow-lg">
            <div class="modal-header cabecera-modal">
                <h5 class="modal-title"><i class="fas fa-key me-2"></i>Recuperar Contraseña</h5>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Cerrar"></button>
            </div>
            <div class="modal-body p-4">
                <form>
                    <div class="mb-3">
                        <label class="form-label">Ingresa tu correo registrado</label>
                        <input type="email" class="form-control" placeholder="tu@correo.com">
                    </div>
                    <button type="submit" class="btn btn-ver w-100 mb-3">Enviar enlace de recuperación</button>
                    <p class="text-center">
                        <a href="#" data-bs-toggle="modal" data-bs-target="#modalLogin" data-bs-dismiss="modal" class="text-morado fw-bold">← Volver al inicio de sesión</a>
                    </p>
                </form>
            </div>
        </div>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js" integrity="sha384-YvpcrYf0tY3lHB60NNkmXc5s9fDVZLESaAA55NDzOxhy9GkcIdslK1eN7N6jIeHz" crossorigin="anonymous"></script>

</body>
</html>