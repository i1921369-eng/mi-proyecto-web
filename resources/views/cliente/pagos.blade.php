<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Finalizar Compra - QARAY</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
  
    <link rel="stylesheet" href="{{ asset('css/cliente/pagos.css') }}">
</head>
<body>

<!--  CABECERA -->
<header class="cabecera-pagina">
    <div class="container d-flex align-items-center justify-content-between py-3">
        <div class="d-flex align-items-center">
            <a href="{{ route('cliente.inicio') }}" class="logo me-4">
                <img src="{{ asset('imagenes/logo1.png') }}" alt="Logo QARAY" style="height: 50px;">
            </a>
            
            <a href="{{ route('cliente.inicio') }}" class="enlace-menu">Inicio</a>
            
            
            <a href="{{ route('cliente.catalogo') }}" class="enlace-menu">Catalogo</a>
            
        </div>

            <a href="{{ route('cliente.carrito') }}" class="nav-link position-relative">
                <i class="fas fa-shopping-cart fa-lg"></i>
                <span class="position-absolute top-0 start-100 translate-middle badge rounded-pill bg-danger">0</span>
            </a>
    </div>
</header>

<!--  CONTENEDOR PRINCIPAL → SIEMPRE SE MUESTRA, SIN ERROR -->
<main class="contenedor-principal py-5">
    <div class="container">
        <h1 class="titulo-principal text-center mb-5"><i class="fas fa-credit-card me-2"></i>Finalizar Compra</h1>

        <!--  DIRECCIÓN DE ENVÍO → CAMPOS VACÍOS PARA LLENAR (SIN auth()->user() al cargar) -->
        <div class="tarjeta-direccion bg-white rounded shadow-sm p-4 p-md-5 mb-5">
            <h2 class="titulo-seccion border-bottom pb-3 mb-4"><i class="fas fa-map-marker-alt me-2"></i>Dirección de Envío</h2>
            
            <div class="row align-items-center">
                <div class="col-md-8">
                    <div class="direccion-actual p-3 rounded bg-light">
                        <p class="mb-1"><strong><input type="text" class="form-control d-inline w-auto" placeholder="Tu nombre completo" id="nombre_envio"></strong></p>
                        <p class="mb-1"><input type="text" class="form-control d-inline w-auto" placeholder="Tu dirección" id="direccion_envio"></p>
                        <p class="mb-1">
                            <input type="text" class="form-control d-inline w-auto" placeholder="Tu ciudad" id="ciudad_envio">
                            , <input type="text" class="form-control d-inline w-auto" placeholder="Tu región" id="region_envio"> - Perú
                        </p>
                        <p class="mb-0 text-muted"><i class="fas fa-phone me-1"></i>
                            <input type="tel" class="form-control d-inline w-auto" placeholder="Tu teléfono" id="telefono_envio">
                        </p>
                    </div>
                </div>
                <div class="col-md-4 text-md-end mt-3 mt-md-0">
                    <button class="btn btn-secundario me-2 mb-2" data-bs-toggle="modal" data-bs-target="#modalEditarDireccion">
                        <i class="fas fa-pen me-1"></i>Editar
                    </button>
                    <button class="btn btn-nueva-direccion mb-2" data-bs-toggle="modal" data-bs-target="#modalAgregarDireccion">
                        <i class="fas fa-plus me-1"></i>Agregar nueva
                    </button>
                </div>
            </div>
        </div>

        <!--  CONTENIDO: PRODUCTOS + PAGO + RESUMEN -->
        <div class="row g-4">
            <!-- COLUMNA IZQUIERDA: Productos + Métodos de Pago -->
            <div class="col-lg-7">
                <!--  PRODUCTOS DEL PEDIDO -->
                <div class="tarjeta-pago bg-white rounded shadow-sm p-4 p-md-5 mb-4">
                    <h2 class="titulo-seccion border-bottom pb-3 mb-4"><i class="fas fa-shopping-bag me-2"></i>Tu Pedido</h2>
                    <div class="lista-productos">
                        <div class="item-producto d-flex align-items-center justify-content-between py-3 border-bottom">
                            <div class="d-flex align-items-center">
                                <img src="{{ asset('imagenes/producto1.jpg') }}" alt="Producto" class="me-3 rounded" style="width: 70px; height: 70px; object-fit: cover;">
                                <div>
                                    <h5 class="mb-1">Alimento Engorda - 6mm</h5>
                                    <p class="mb-0 text-muted small">Cantidad: 2</p>
                                    <p class="mb-0 text-naranja small">-20% descuento</p>
                                </div>
                            </div>
                            <div class="text-end">
                                <p class="mb-0 fw-bold">S/ 104.00</p>
                                <p class="mb-0 text-muted small text-decoration-line-through">S/ 130.00</p>
                            </div>
                        </div>
                        <div class="item-producto d-flex align-items-center justify-content-between py-3 border-bottom">
                            <div class="d-flex align-items-center">
                                <img src="{{ asset('imagenes/producto2.jpg') }}" alt="Producto" class="me-3 rounded" style="width: 70px; height: 70px; object-fit: cover;">
                                <div>
                                    <h5 class="mb-1">Peces de Ornamentación - Koi</h5>
                                    <p class="mb-0 text-muted small">Cantidad: 1</p>
                                    <p class="mb-0 text-naranja small">-15% descuento</p>
                                </div>
                            </div>
                            <div class="text-end">
                                <p class="mb-0 fw-bold">S/ 85.00</p>
                                <p class="mb-0 text-muted small text-decoration-line-through">S/ 100.00</p>
                            </div>
                        </div>
                        <div class="item-producto d-flex align-items-center justify-content-between py-3">
                            <div class="d-flex align-items-center">
                                <img src="{{ asset('imagenes/producto3.jpg') }}" alt="Producto" class="me-3 rounded" style="width: 70px; height: 70px; object-fit: cover;">
                                <div>
                                    <h5 class="mb-1">Accesorios para Estanque</h5>
                                    <p class="mb-0 text-muted small">Cantidad: 1</p>
                                </div>
                            </div>
                            <div class="text-end">
                                <p class="mb-0 fw-bold">S/ 45.00</p>
                            </div>
                        </div>
                    </div>
                </div>

                <!--  MÉTODOS DE PAGO -->
                <div class="tarjeta-pago bg-white rounded shadow-sm p-4 p-md-5">
                    <h2 class="titulo-seccion border-bottom pb-3 mb-4"><i class="fas fa-credit-card me-2"></i>Método de Pago</h2>
                    
                    <form id="formPago">
                        <!-- Opción: Tarjeta -->
                        <div class="metodo-pago mb-3">
                            <label class="form-label d-flex align-items-center p-3 border rounded bg-light cursor-pointer mb-0">
                                <input type="radio" name="metodo_pago" value="tarjeta" class="me-3" data-bs-toggle="collapse" data-bs-target="#seccionTarjeta">
                                <i class="fas fa-credit-card fa-2x me-3 text-naranja"></i>
                                <span class="fw-medium">Tarjeta de Crédito / Débito</span>
                                <div class="ms-auto">
                                    <img src="{{ asset('imagenes/visa.png') }}" alt="Visa" height="30" class="me-1">
                                    <img src="{{ asset('imagenes/mastercard.png') }}" alt="Mastercard" height="30" class="me-1">
                                </div>
                            </label>
                            <div id="seccionTarjeta" class="collapse mt-3">
                                <div class="p-3 border rounded bg-white">
                                    <div class="mb-3">
                                        <label class="form-label">Número de tarjeta</label>
                                        <input type="text" class="form-control" placeholder="1234 5678 9012 3456">
                                    </div>
                                    <div class="row g-3 mb-3">
                                        <div class="col-md-6">
                                            <label class="form-label">Fecha de vencimiento (MM/AA)</label>
                                            <input type="text" class="form-control" placeholder="08/29">
                                        </div>
                                        <div class="col-md-6">
                                            <label class="form-label">CVV</label>
                                            <input type="password" class="form-control" placeholder="123">
                                        </div>
                                    </div>
                                    <div class="mb-0">
                                        <label class="form-label">Nombre del titular</label>
                                        <input type="text" class="form-control" placeholder="Juan Pérez">
                                    </div>
                                </div>
                            </div>
                        </div>

                        <!-- Opción: Yape -->
                        <div class="metodo-pago mb-3">
                            <label class="form-label d-flex align-items-center p-3 border rounded bg-light cursor-pointer mb-0">
                                <input type="radio" name="metodo_pago" value="yape" class="me-3" data-bs-toggle="collapse" data-bs-target="#seccionYape">
                                <img src="{{ asset('imagenes/yape.png') }}" alt="Yape" height="40" class="me-3">
                                <span class="fw-medium">Yape</span>
                            </label>
                            <div id="seccionYape" class="collapse mt-3">
                                <div class="p-3 border rounded bg-white">
                                    <div class="mb-0">
                                        <label class="form-label">Número de celular</label>
                                        <input type="tel" class="form-control" placeholder="987 654 321">
                                        <p class="text-muted small mt-2">* Se enviará la solicitud de pago al número indicado</p>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <!-- Opción: Transferencia -->
                        <div class="metodo-pago">
                            <label class="form-label d-flex align-items-center p-3 border rounded bg-light cursor-pointer mb-0">
                                <input type="radio" name="metodo_pago" value="transferencia" class="me-3" data-bs-toggle="collapse" data-bs-target="#seccionTransferencia">
                                <i class="fas fa-university fa-2x me-3 text-naranja"></i>
                                <span class="fw-medium">Transferencia Bancaria</span>
                            </label>
                            <div id="seccionTransferencia" class="collapse mt-3">
                                <div class="p-3 border rounded bg-white">
                                    <p class="mb-2"><strong>Datos de la cuenta:</strong></p>
                                    <p class="mb-1">Banco: BBVA</p>
                                    <p class="mb-1">Cuenta: 00123456789</p>
                                    <p class="mb-1">CCI: 01100100012345678901</p>
                                    <p class="mb-0">Titular: QARAY EIRL</p>
                                    <p class="text-muted small mt-2">* Enviar comprobante a pagos@qaray.pe</p>
                                </div>
                            </div>
                        </div>
                    </form>
                </div>
            </div>

            <!-- COLUMNA DERECHA: Resumen del Pedido -->
            <div class="col-lg-5">
                <div class="tarjeta-resumen bg-white rounded shadow-sm p-4 p-md-5 sticky-top" style="top: 20px;">
                    <h2 class="titulo-seccion border-bottom pb-3 mb-4"><i class="fas fa-receipt me-2"></i>Resumen del Pedido</h2>
                    
                    <div class="fila-resumen d-flex justify-content-between py-2">
                        <span>Subtotal:</span>
                        <span class="valor">S/ 234.00</span>
                    </div>
                    <div class="fila-resumen d-flex justify-content-between py-2">
                        <span>Descuentos:</span>
                        <span class="valor text-danger">- S/ 41.00</span>
                    </div>
                    <div class="fila-resumen d-flex justify-content-between py-2">
                        <span>Envío:</span>
                        <span class="valor text-success">GRATIS</span>
                    </div>

                    <hr class="my-3">

                    <div class="fila-resumen total d-flex justify-content-between py-3 mb-4">
                        <span class="fs-4 fw-bold">Total a pagar:</span>
                        <span class="valor fs-4 fw-bold text-naranja">S/ 193.00</span>
                    </div>

                    <!-- BOTÓN: Abre el modal que verifica login -->
                    <button type="button" class="btn btn-pagar w-100 py-3 mb-4" data-bs-toggle="modal" data-bs-target="#modalConfirmarCompra">
                        <i class="fas fa-lock me-2"></i>Finalizar Compra Segura
                    </button>

                    <p class="text-center small text-muted mb-4">
                        <i class="fas fa-shield-alt me-1"></i>Tu pago está protegido con encriptación SSL
                    </p>

                    <a href="{{ route('cliente.carrito') }}" class="btn btn-outline-secondary w-100">
                        <i class="fas fa-arrow-left me-2"></i>Volver al Carrito
                    </a>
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

<!--  MODALES -->

<!-- Modal Agregar Dirección -->
<div class="modal fade" id="modalAgregarDireccion" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content border-0 shadow-lg">
            <div class="modal-header cabecera-modal">
                <h5 class="modal-title"><i class="fas fa-plus me-2"></i>Agregar Dirección de Envío</h5>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Cerrar"></button>
            </div>
            <div class="modal-body p-4">
                <form>
                    <div class="mb-3">
                        <label class="form-label">Dirección</label>
                        <input type="text" class="form-control" placeholder="Calle, Número, Urb.">
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Referencia</label>
                        <input type="text" class="form-control" placeholder="Al lado de ...">
                    </div>
                    <div class="row g-3">
                        <div class="col-md-6">
                            <label class="form-label">Ciudad</label>
                            <input type="text" class="form-control" placeholder="Huancayo">
                        </div>
                        <div class="col-md-6">
                            <label class="form-label">Región</label>
                            <input type="text" class="form-control" placeholder="Junín">
                        </div>
                    </div>
                    <div class="mt-3">
                        <label class="form-label">Código Postal</label>
                        <input type="text" class="form-control" placeholder="12345">
                    </div>
                </form>
            </div>
            <div class="modal-footer border-0 pt-0">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancelar</button>
                <button type="button" class="btn btn-guardar" data-bs-dismiss="modal">Guardar Dirección</button>
            </div>
        </div>
    </div>
</div>

<!-- Modal Confirmar Compra → AQUÍ VA LA LÓGICA DEL AVISO DE LOGIN -->
<div class="modal fade" id="modalConfirmarCompra" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content border-0 shadow-lg">
            @guest
            <!--  SI NO ESTÁ LOGUEADO → AVISO PARA INICIAR SESIÓN -->
            <div class="modal-header cabecera-aviso">
                <h5 class="modal-title"><i class="fas fa-lock me-2"></i>¡Necesitas iniciar sesión!</h5>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Cerrar"></button>
            </div>
            <div class="modal-body p-5 text-center">
                <i class="fas fa-user-circle fa-4x mb-4 text-naranja"></i>
                <h4 class="mb-3">Para finalizar tu compra y confirmar tu pedido</h4>
                <p class="mb-4">Es necesario que inicies sesión con tu cuenta o te registres como cliente. Así podremos guardar tu pedido y procesar tu pago de forma segura.</p>
                <div class="d-flex justify-content-center gap-3 flex-wrap">
                    <a href="{{ route('cliente.inicio') }}" class="btn btn-guardar px-5 py-3">
                        <i class="fas fa-sign-in-alt me-2"></i>Iniciar Sesión
                    </a>
                    <a href="{{ route('cliente.inicio') }}" class="btn btn-secundario px-5 py-3">
                        <i class="fas fa-user-plus me-2"></i>Crear Cuenta
                    </a>
                </div>
                <hr class="my-4">
                <p class="mb-0">¿Prefieres seguir comprando?<br>
                    <a href="{{ route('cliente.catalogo') }}" class="text-decoration-underline text-naranja fw-medium">Volver al catálogo</a>
                </p>
            </div>
            @else
            <!--  SI ESTÁ LOGUEADO → CONFIRMACIÓN DE PAGO -->
            <div class="modal-header cabecera-modal">
                <h5 class="modal-title"><i class="fas fa-check-circle me-2"></i>Confirmar Compra</h5>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Cerrar"></button>
            </div>
            <div class="modal-body p-4">
                <p>¿Estás seguro de finalizar tu compra por un total de <strong class="text-naranja">S/ 193.00</strong>?</p>
                <p class="text-muted small">Al confirmar, tu pedido será procesado y recibirás la confirmación por correo.</p>
            </div>
            <div class="modal-footer border-0 pt-0">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancelar</button>
                <a href="{{ route('cliente.confirmacion_pago') }}" class="btn btn-guardar">Confirmar y Pagar</a>
            </div>
            @endguest
        </div>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>