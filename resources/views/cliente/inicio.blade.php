<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Inicio - QARAY | Alimentos para Truchas</title>

   
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-QWTKZyjpPEjISv5WaRU9OFeRpok6YctnYmDr5pNlyT2bRjXh0JMhjY6hW+ALEwIH" crossorigin="anonymous">
    
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    
    <meta name="csrf-token" content="{{ csrf_token() }}">
    
    <link rel="stylesheet" href="{{ asset('css/cliente/inicio.css') }}">
</head>
<body>

<!-- ENCABEZADO / NAVEGACIÓN -->
<header>
    <nav class="navbar navbar-expand-lg fixed-top">
        <div class="container">
            <!-- Logo -->
            <a class="navbar-brand d-flex align-items-center" href="{{ route('cliente.inicio') }}">
                <img src="{{ asset('imagenes/logo1.png') }}" alt="Logo QARAY" class="logo me-2">
                <span class="fw-bold">QARAY</span>
            </a>

            <!-- Botón móvil -->
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav" aria-controls="navbarNav" aria-expanded="false" aria-label="Toggle navigation">
                <span class="navbar-toggler-icon"></span>
            </button>

            <!-- Menú -->
            <div class="collapse navbar-collapse" id="navbarNav">
                <ul class="navbar-nav mx-auto align-items-center gap-3">
                    <li class="nav-item">
                        <a class="nav-link {{ request()->is('catalogo') ? 'active' : '' }}" href="{{ route('cliente.catalogo') }}">Catálogo</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link {{ request()->is('nosotros') ? 'active' : '' }}" href="{{ route('cliente.nosotros') }}">Nosotros</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link {{ request()->is('contacto') ? 'active' : '' }}" href="{{ route('cliente.contacto') }}">Contacto</a>
                    </li>
                    <!-- Buscador CENTRADO como pediste -->
                    <li class="nav-item buscador-nav mx-auto">
                        <form id="formBuscar" class="d-flex">
                            <input type="text" id="busqueda" class="form-control me-2" placeholder="Buscar producto...">
                            <button type="submit" class="btn btn-buscar"><i class="fas fa-search"></i></button>
                        </form>
                    </li>
                </ul>

                <!-- Acciones derecha -->
                <div class="d-flex align-items-center gap-3">
                    <!-- 🛒 Carrito SIEMPRE visible -->
                    <a href="{{ route('cliente.carrito') }}" class="nav-link position-relative">
                        <i class="fas fa-shopping-cart fa-lg"></i>
                        <span class="position-absolute top-0 start-100 translate-middle badge rounded-pill bg-danger">0</span>
                    </a>

                    @auth
                        <!--  USUARIO LOGUEADO -->
                        <a href="{{ route('cliente.mi_cuenta') }}" class="nav-link">
                            <i class="fas fa-user me-1"></i> Mi Cuenta
                        </a>
                        <a href="{{ route('cliente.mis_pedidos') }}" class="nav-link">
                            <i class="fas fa-list-alt me-1"></i> Mis Pedidos
                        </a>
                        <form action="{{ route('logout') }}" method="POST" class="d-inline">
                            @csrf
                            <button type="submit" class="nav-link btn p-0" onclick="return confirm('¿Estás seguro de cerrar sesión?')">
                                <i class="fas fa-sign-out-alt me-1"></i> Cerrar Sesión
                            </button>
                        </form>
                    @else
                        <!--  VISITANTE -->
                        <button class="nav-link btn p-0" data-bs-toggle="modal" data-bs-target="#modalLogin">
                            <i class="fas fa-sign-in-alt me-1"></i> Iniciar Sesión
                        </button>
                    @endauth
                </div>
            </div>
        </div>
    </nav>
</header>

<!--  CONTENIDO PRINCIPAL -->
<main class="main-content">
    <!-- Sección bienvenida -->
    <section class="bienvenida py-5">
        <div class="container">
            <div class="row align-items-center g-4">
                <div class="col-lg-6">
                    <h1 class="mb-3">Venta de alimentos para truchas <span class="text-naranja">¡QARAY!</span></h1>
                    <p class="lead">Contamos con 5 años de experiencia en la venta y distribución de alimentos para truchas. QARAY te ofrece la más amplia variedad de alimento de calidad Aquatech para una mejor producción.</p>
                </div>
                <div class="col-lg-6">
                    <!-- Carrusel Bootstrap -->
                    <div id="carouselPrincipal" class="carousel slide shadow-lg rounded-4 overflow-hidden" data-bs-ride="carousel">
                        <div class="carousel-indicators">
                            <button type="button" data-bs-target="#carouselPrincipal" data-bs-slide-to="0" class="active" aria-current="true" aria-label="Slide 1"></button>
                            <button type="button" data-bs-target="#carouselPrincipal" data-bs-slide-to="1" aria-label="Slide 2"></button>
                            <button type="button" data-bs-target="#carouselPrincipal" data-bs-slide-to="2" aria-label="Slide 3"></button>
                            <button type="button" data-bs-target="#carouselPrincipal" data-bs-slide-to="3" aria-label="Slide 4"></button>
                        </div>
                        <div class="carousel-inner">
                            <div class="carousel-item active">
                                <img src="{{ asset('imagenes/carousel2.png') }}" class="d-block w-100" alt="Alimento Aquatech para Truchas">
                            </div>
                            <div class="carousel-item">
                                <img src="{{ asset('imagenes/carousel1.png') }}" class="d-block w-100" alt="Presentación de Aquatech">
                            </div>
                            <div class="carousel-item">
                                <img src="{{ asset('imagenes/carousel3.jpeg') }}" class="d-block w-100" alt="Variedad de productos QARAY">
                            </div>
                            <div class="carousel-item">
                                <img src="{{ asset('imagenes/carousel4.jpeg') }}" class="d-block w-100" alt="Beneficios del alimento QARAY">
                            </div>
                        </div>
                        <button class="carousel-control-prev" type="button" data-bs-target="#carouselPrincipal" data-bs-slide="prev">
                            <span class="carousel-control-prev-icon" aria-hidden="true"></span>
                            <span class="visually-hidden">Anterior</span>
                        </button>
                        <button class="carousel-control-next" type="button" data-bs-target="#carouselPrincipal" data-bs-slide="next">
                            <span class="carousel-control-next-icon" aria-hidden="true"></span>
                            <span class="visually-hidden">Siguiente</span>
                        </button>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Productos más vendidos -->
    <section class="productos-destacados py-5 bg-gris-claro">
        <div class="container">
            <h2 class="text-center mb-5 text-morado">Productos más vendidos</h2>
            <div class="row g-4">
                <!-- Producto 1 -->
                <div class="col-md-4">
                    <div class="tarjeta-producto h-100 shadow-sm">
                        <img src="{{ asset('imagenes/producto1.jpg') }}" alt="Alimento Inicio - Alevines" class="card-img-top p-3">
                        <div class="card-body d-flex flex-column">
                            <h5 class="card-title">Alimento Inicio - Alevines</h5>
                            <p class="card-text flex-grow-1">Partícula fina, alto contenido proteico para la primera etapa de desarrollo de la trucha.</p>
                            <div class="precio fw-bold text-naranja mb-2">S/ 45.00</div>
                            <div class="d-flex gap-2">
                                <button class="btn btn-agregar-carrito w-50" data-id="1">
                                    <i class="fas fa-cart-plus me-1"></i> Agregar
                                </button>
                                <button class="btn btn-detalle w-50" data-id="1">
                                    <i class="fas fa-eye me-1"></i> Detalle
                                </button>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Producto 2 -->
                <div class="col-md-4">
                    <div class="tarjeta-producto h-100 shadow-sm">
                        <img src="{{ asset('imagenes/producto2.jpg') }}" alt="Alimento Crecimiento 3mm" class="card-img-top p-3">
                        <div class="card-body d-flex flex-column">
                            <h5 class="card-title">Alimento Crecimiento - 3mm</h5>
                            <p class="card-text flex-grow-1">Equilibrio ideal de nutrientes para un crecimiento rápido y saludable en etapa intermedia.</p>
                            <div class="precio fw-bold text-naranja mb-2">S/ 55.00</div>
                            <div class="d-flex gap-2">
                                <button class="btn btn-agregar-carrito w-50" data-id="2">
                                    <i class="fas fa-cart-plus me-1"></i> Agregar
                                </button>
                                <button class="btn btn-detalle w-50" data-id="2">
                                    <i class="fas fa-eye me-1"></i> Detalle
                                </button>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Producto 3 -->
                <div class="col-md-4">
                    <div class="tarjeta-producto h-100 shadow-sm">
                        <img src="{{ asset('imagenes/producto3.jpg') }}" alt="Alimento Engorda 6mm" class="card-img-top p-3">
                        <div class="card-body d-flex flex-column">
                            <h5 class="card-title">Alimento Engorda - 6mm</h5>
                            <p class="card-text flex-grow-1">Fórmula concentrada para maximizar el peso corporal y la calidad final del pescado.</p>
                            <div class="precio fw-bold text-naranja mb-2">S/ 65.00</div>
                            <div class="d-flex gap-2">
                                <button class="btn btn-agregar-carrito w-50" data-id="3">
                                    <i class="fas fa-cart-plus me-1"></i> Agregar
                                </button>
                                <button class="btn btn-detalle w-50" data-id="3">
                                    <i class="fas fa-eye me-1"></i> Detalle
                                </button>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>
</main>

<!--  PIE DE PÁGINA -->
<footer class="pie-pagina bg-oscuro text-white py-4">
    <div class="container text-center">
        <p class="mb-2">&copy; 2026 QARAY - Todos los derechos reservados</p>
        <div>
            <a href="{{ route('cliente.contacto') }}" class="text-white me-3">Contacto</a>
            <a href="#" class="text-white me-3">Políticas de Privacidad</a>
            <a href="#" class="text-white">Términos y Condiciones</a>
        </div>
    </div>
</footer>

<!--  MODALES (solo estructura visual) -->
<!-- Modal Iniciar Sesión -->
<div class="modal fade" id="modalLogin" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content border-0 shadow-lg">
            <div class="modal-header cabecera-modal">
                <h5 class="modal-title"><i class="fas fa-sign-in-alt me-2"></i>Iniciar Sesión</h5>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Cerrar"></button>
            </div>
            <div class="modal-body p-4">
                <form id="formLogin">
                    <div class="mb-3">
                        <label class="form-label">Correo o Teléfono</label>
                        <input type="text" id="loginUsuario" class="form-control" placeholder="tu@correo.com">
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Contraseña</label>
                        <input type="password" id="loginContrasena" class="form-control" placeholder="Tu contraseña">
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
                <form id="formRegistro">
                    <div class="mb-3">
                        <label class="form-label">Nombre completo</label>
                        <input type="text" id="regNombre" class="form-control" placeholder="Tu nombre">
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Correo electrónico</label>
                        <input type="email" id="regEmail" class="form-control" placeholder="tu@correo.com">
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Teléfono</label>
                        <input type="text" id="regTelefono" class="form-control" placeholder="Tu teléfono">
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Contraseña</label>
                        <input type="password" id="regContrasena" class="form-control" placeholder="Crea una contraseña">
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Repetir contraseña</label>
                        <input type="password" id="regContrasenaConfirmar" class="form-control" placeholder="Repite tu contraseña">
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
                <form id="formRecuperar">
                    <div class="mb-3">
                        <label class="form-label">Ingresa tu correo registrado</label>
                        <input type="email" id="recuperarEmail" class="form-control" placeholder="tu@correo.com">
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

<!--  Bootstrap JS -->
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js" integrity="sha384-YvpcrYf0tY3lHB60NNkmXc5s9fDVZLESaAA55NDzOxhy9GkcIdslK1eN7N6jIeHz" crossorigin="anonymous"></script>

</body>
</html>