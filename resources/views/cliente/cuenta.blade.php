<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Mi Cuenta - QARAY</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-QWTKZyjpPEjISv5WaRU9OFeRjXh0JMhjY6hW+ALEwIH" crossorigin="anonymous">
    
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">

    <link rel="stylesheet" href="{{ asset('css/cliente/cuenta.css') }}">
</head>
<body>

<!--  CABECERA / NAVBAR -->
<header class="cabecera-pagina">
    <nav class="navbar navbar-expand-lg">
        <div class="container d-flex align-items-center justify-content-between">
            <!-- Menú Izquierda: Logo + Inicio -->
            <div class="d-flex align-items-center">
                <a href="{{ route('cliente.inicio') }}" class="logo me-4">
                    <img src="{{ asset('imagenes/logo1.png') }}" alt="Logo QARAY" style="height: 50px;">
                </a>
                <a href="{{ route('cliente.inicio') }}" class="enlace-menu">
                    <i class="fas fa-home me-1"></i>Inicio
                </a>
            </div>

            <!-- Botón móvil -->
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav" aria-controls="navbarNav" aria-expanded="false" aria-label="Toggle navigation">
                <span class="navbar-toggler-icon"></span>
            </button>

            <!-- Menú Derecha -->
            <div class="collapse navbar-collapse" id="navbarNav">
                <ul class="navbar-nav ms-auto align-items-center gap-3">
                    <li class="nav-item">
                        <a href="{{ route('cliente.catalogo') }}" class="enlace-menu">
                            <i class="fas fa-fish me-1"></i>Catálogo
                        </a>
                    </li>

                    @if(auth()->user() && auth()->user()->rol === 'admin')
                        <li class="nav-item">
                            <a href="{{ route('panel_control') }}" class="btn btn-panel">
                                <i class="fas fa-tachometer-alt me-1"></i>Panel de Control
                            </a>
                        </li>
                    @endif

                    <li class="nav-item">
                        <a href="{{ route('cliente.carrito') }}" class="enlace-menu position-relative">
                            <i class="fas fa-shopping-cart fa-lg"></i>
                            <span class="position-absolute top-0 start-100 translate-middle badge rounded-pill bg-danger">0</span>
                        </a>
                    </li>

                    <li class="nav-item">
                        <a href="{{ route('cliente.mi_cuenta') }}" class="enlace-menu activo">
                            <i class="fas fa-user me-1"></i>Mi Cuenta
                        </a>
                    </li>

                    <li class="nav-item">
                        <form action="{{ route('logout') }}" method="POST" class="d-inline">
                            @csrf
                            <button type="submit" class="btn btn-salir" onclick="return confirm('¿Cerrar sesión?')">
                                <i class="fas fa-sign-out-alt me-1"></i>Cerrar Sesión
                            </button>
                        </form>
                    </li>
                </ul>
            </div>
        </div>
    </nav>
</header>

<!-- CONTENEDOR PRINCIPAL -->
<main class="contenedor-principal py-5">
    <div class="container">
        <h1 class="titulo-principal text-center mb-5"><i class="fas fa-user-circle me-2"></i>Mi Cuenta</h1>

        <!-- PESTAÑAS DE NAVEGACIÓN (Bootstrap Navs nativo) -->
        <ul class="nav nav-pills mb-4 justify-content-center" id="pestanasCuenta" role="tablist">
            <li class="nav-item" role="presentation">
                <button class="nav-link active" id="datos-tab" data-bs-toggle="pill" data-bs-target="#datos" type="button" role="tab" aria-controls="datos" aria-selected="true">
                    <i class="fas fa-edit me-1"></i> Datos Personales
                </button>
            </li>
            <li class="nav-item" role="presentation">
                <button class="nav-link" id="documentos-tab" data-bs-toggle="pill" data-bs-target="#documentos" type="button" role="tab" aria-controls="documentos" aria-selected="false">
                    <i class="fas fa-file-alt me-1"></i> Mis Documentos
                </button>
            </li>
            <li class="nav-item" role="presentation">
                <button class="nav-link" id="direcciones-tab" data-bs-toggle="pill" data-bs-target="#direcciones" type="button" role="tab" aria-controls="direcciones" aria-selected="false">
                    <i class="fas fa-map-marker-alt me-1"></i> Mis Direcciones
                </button>
            </li>
            <li class="nav-item" role="presentation">
                <button class="nav-link" id="seguridad-tab" data-bs-toggle="pill" data-bs-target="#seguridad" type="button" role="tab" aria-controls="seguridad" aria-selected="false">
                    <i class="fas fa-shield-alt me-1"></i> Seguridad
                </button>
            </li>
        </ul>

        <!--  CONTENIDO DE LAS PESTAÑAS -->
        <div class="tab-content" id="contenidoPestanas">
            
            <!-- PESTAÑA 1: DATOS PERSONALES -->
            <div class="tab-pane fade show active" id="datos" role="tabpanel" aria-labelledby="datos-tab">
                <div class="tarjeta-cuenta bg-white rounded shadow-sm p-4 p-md-5 mx-auto" style="max-width: 800px;">
                    <h3 class="titulo-seccion border-bottom pb-3 mb-4"><i class="fas fa-user me-2"></i>Información Personal</h3>
                    
                    <form>
                        <div class="row g-4">
                            <div class="col-md-6">
                                <label class="form-label fw-medium">Nombre Completo</label>
                                <input type="text" class="form-control form-control-lg" placeholder="Tu nombre completo" value="{{ auth()->user()->nombre ?? '' }}">
                            </div>
                            <div class="col-md-6">
                                <label class="form-label fw-medium">Correo Electrónico</label>
                                <input type="email" class="form-control form-control-lg" placeholder="tu@correo.com" value="{{ auth()->user()->email ?? '' }}">
                            </div>
                            <div class="col-md-6">
                                <label class="form-label fw-medium">Teléfono / Celular</label>
                                <input type="tel" class="form-control form-control-lg" placeholder="987 654 321" value="{{ auth()->user()->telefono ?? '' }}">
                            </div>
                            <div class="col-md-6">
                                <label class="form-label fw-medium">Saldo Disponible</label>
                                <input type="text" class="form-control form-control-lg bg-light" placeholder="S/ 0.00" value="S/ {{ auth()->user()->saldo ?? '0.00' }}" readonly>
                            </div>
                        </div>

                        <div class="text-center mt-5">
                            <button type="button" class="btn btn-guardar px-5 py-3" data-bs-toggle="modal" data-bs-target="#modalGuardarDatos">
                                <i class="fas fa-save me-2"></i>Guardar Cambios
                            </button>
                        </div>
                    </form>
                </div>
            </div>

            <!-- PESTAÑA 2: DOCUMENTOS -->
            <div class="tab-pane fade" id="documentos" role="tabpanel" aria-labelledby="documentos-tab">
                <div class="tarjeta-cuenta bg-white rounded shadow-sm p-4 p-md-5 mx-auto" style="max-width: 800px;">
                    <h3 class="titulo-seccion border-bottom pb-3 mb-4"><i class="fas fa-file-alt me-2"></i>Documentos Oficiales</h3>
                    
                    <form>
                        <div class="row g-4">
                            <div class="col-md-6">
                                <label class="form-label fw-medium">DNI / Documento de Identidad</label>
                                <input type="text" class="form-control form-control-lg" placeholder="Número de DNI" value="{{ auth()->user()->dni ?? '' }}">
                            </div>
                            <div class="col-md-6">
                                <label class="form-label fw-medium">RUC (si aplica)</label>
                                <input type="text" class="form-control form-control-lg" placeholder="Número de RUC" value="{{ auth()->user()->ruc ?? '' }}">
                            </div>
                            <div class="col-md-6">
                                <label class="form-label fw-medium">Fecha de Nacimiento</label>
                                <input type="date" class="form-control form-control-lg" value="{{ auth()->user()->fecha_nacimiento ?? '' }}">
                            </div>
                            <div class="col-md-6">
                                <label class="form-label fw-medium">Sexo</label>
                                <select class="form-control form-control-lg">
                                    <option value="">Seleccionar</option>
                                    <option value="M" {{ auth()->user()->sexo == 'M' ? 'selected' : '' }}>Masculino</option>
                                    <option value="F" {{ auth()->user()->sexo == 'F' ? 'selected' : '' }}>Femenino</option>
                                    <option value="O">Otro</option>
                                </select>
                            </div>
                        </div>

                        <div class="text-center mt-5">
                            <button type="button" class="btn btn-guardar px-5 py-3" data-bs-toggle="modal" data-bs-target="#modalGuardarDocumentos">
                                <i class="fas fa-save me-2"></i>Actualizar Documentos
                            </button>
                        </div>
                    </form>
                </div>
            </div>

            <!-- PESTAÑA 3: DIRECCIONES -->
            <div class="tab-pane fade" id="direcciones" role="tabpanel" aria-labelledby="direcciones-tab">
                <div class="tarjeta-cuenta bg-white rounded shadow-sm p-4 p-md-5 mx-auto" style="max-width: 800px;">
                    <h3 class="titulo-seccion border-bottom pb-3 mb-4"><i class="fas fa-map-marker-alt me-2"></i>Direcciones de Envío</h3>
                    
                    <form>
                        <div class="row g-4">
                            <div class="col-12">
                                <label class="form-label fw-medium">Dirección Principal</label>
                                <input type="text" class="form-control form-control-lg" placeholder="Calle, Número, Distrito" value="{{ auth()->user()->direccion ?? '' }}">
                            </div>
                            <div class="col-12">
                                <label class="form-label fw-medium">Referencia</label>
                                <input type="text" class="form-control form-control-lg" placeholder="Al lado de ... / Frente a ..." value="{{ auth()->user()->referencia ?? '' }}">
                            </div>
                            <div class="col-md-6">
                                <label class="form-label fw-medium">Región / Ciudad</label>
                                <input type="text" class="form-control form-control-lg" placeholder="Huancayo, Junín" value="{{ auth()->user()->ciudad ?? '' }}">
                            </div>
                            <div class="col-md-6">
                                <label class="form-label fw-medium">Código Postal</label>
                                <input type="text" class="form-control form-control-lg" placeholder="12345" value="{{ auth()->user()->codigo_postal ?? '' }}">
                            </div>
                        </div>

                        <div class="text-center mt-5">
                            <button type="button" class="btn btn-guardar px-5 py-3" data-bs-toggle="modal" data-bs-target="#modalGuardarDireccion">
                                <i class="fas fa-save me-2"></i>Guardar Dirección
                            </button>
                        </div>
                    </form>
                </div>
            </div>

            <!-- PESTAÑA 4: SEGURIDAD -->
            <div class="tab-pane fade" id="seguridad" role="tabpanel" aria-labelledby="seguridad-tab">
                <div class="tarjeta-cuenta bg-white rounded shadow-sm p-4 p-md-5 mx-auto" style="max-width: 800px;">
                    <h3 class="titulo-seccion border-bottom pb-3 mb-4"><i class="fas fa-shield-alt me-2"></i>Seguridad de la Cuenta</h3>
                    
                    <form>
                        <div class="row g-4">
                            <div class="col-12">
                                <label class="form-label fw-medium">Contraseña Actual</label>
                                <input type="password" class="form-control form-control-lg" placeholder="Ingresa tu contraseña actual">
                            </div>
                            <div class="col-md-6">
                                <label class="form-label fw-medium">Nueva Contraseña</label>
                                <input type="password" class="form-control form-control-lg" placeholder="Nueva contraseña">
                            </div>
                            <div class="col-md-6">
                                <label class="form-label fw-medium">Confirmar Nueva Contraseña</label>
                                <input type="password" class="form-control form-control-lg" placeholder="Repite la nueva contraseña">
                            </div>
                        </div>

                        <div class="text-center mt-5">
                            <button type="button" class="btn btn-guardar px-5 py-3" data-bs-toggle="modal" data-bs-target="#modalCambiarContrasena">
                                <i class="fas fa-key me-2"></i>Cambiar Contraseña
                            </button>
                        </div>
                    </form>

                    <hr class="my-5">

                    <div class="text-center">
                        <button type="button" class="btn btn-danger px-5 py-3" data-bs-toggle="modal" data-bs-target="#modalEliminarCuenta">
                            <i class="fas fa-trash-alt me-2"></i>Eliminar Mi Cuenta
                        </button>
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
<!-- Modal Guardar Datos Personales -->
<div class="modal fade" id="modalGuardarDatos" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content border-0 shadow-lg">
            <div class="modal-header cabecera-modal">
                <h5 class="modal-title"><i class="fas fa-check-circle me-2"></i>Confirmar Cambios</h5>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Cerrar"></button>
            </div>
            <div class="modal-body p-4">
                <p>¿Estás seguro de guardar los cambios en tus datos personales?</p>
            </div>
            <div class="modal-footer border-0 pt-0">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancelar</button>
                <button type="button" class="btn btn-guardar">Guardar</button>
            </div>
        </div>
    </div>
</div>

<!-- Modal Guardar Documentos -->
<div class="modal fade" id="modalGuardarDocumentos" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content border-0 shadow-lg">
            <div class="modal-header cabecera-modal">
                <h5 class="modal-title"><i class="fas fa-check-circle me-2"></i>Confirmar Actualización</h5>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Cerrar"></button>
            </div>
            <div class="modal-body p-4">
                <p>¿Estás seguro de actualizar tu información de documentos?</p>
            </div>
            <div class="modal-footer border-0 pt-0">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancelar</button>
                <button type="button" class="btn btn-guardar">Actualizar</button>
            </div>
        </div>
    </div>
</div>

<!-- Modal Guardar Dirección -->
<div class="modal fade" id="modalGuardarDireccion" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content border-0 shadow-lg">
            <div class="modal-header cabecera-modal">
                <h5 class="modal-title"><i class="fas fa-check-circle me-2"></i>Guardar Dirección</h5>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Cerrar"></button>
            </div>
            <div class="modal-body p-4">
                <p>¿Estás seguro de guardar esta dirección de envío?</p>
            </div>
            <div class="modal-footer border-0 pt-0">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancelar</button>
                <button type="button" class="btn btn-guardar">Guardar</button>
            </div>
        </div>
    </div>
</div>

<!-- Modal Cambiar Contraseña -->
<div class="modal fade" id="modalCambiarContrasena" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content border-0 shadow-lg">
            <div class="modal-header cabecera-modal">
                <h5 class="modal-title"><i class="fas fa-key me-2"></i>Cambiar Contraseña</h5>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Cerrar"></button>
            </div>
            <div class="modal-body p-4">
                <p>¿Estás seguro de cambiar tu contraseña? Deberás iniciar sesión nuevamente después.</p>
            </div>
            <div class="modal-footer border-0 pt-0">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancelar</button>
                <button type="button" class="btn btn-guardar">Cambiar Contraseña</button>
            </div>
        </div>
    </div>
</div>

<!-- Modal Eliminar Cuenta -->
<div class="modal fade" id="modalEliminarCuenta" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content border-0 shadow-lg">
            <div class="modal-header bg-danger text-white">
                <h5 class="modal-title"><i class="fas fa-exclamation-triangle me-2"></i>Eliminar Cuenta</h5>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Cerrar"></button>
            </div>
            <div class="modal-body p-4">
                <p>¿Estás seguro de eliminar tu cuenta permanentemente? <strong>Esta acción no se puede deshacer.</strong> Se perderán todos tus datos, pedidos y saldo.</p>
            </div>
            <div class="modal-footer border-0 pt-0">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancelar</button>
                <button type="button" class="btn btn-danger">Sí, eliminar mi cuenta</button>
            </div>
        </div>
    </div>
</div>


<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js" 
integrity="sha384-YvpcrYf0tY3lHB60NNkmXc5s9fDVZLESaAA55NDzOxhy9GkcIdslK1eN7N6jIeHz" crossorigin="anonymous"></script>

</body>
</html>