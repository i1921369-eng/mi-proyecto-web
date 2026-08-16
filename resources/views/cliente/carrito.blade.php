<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Carrito de Compras - QARAY</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-QWTKZyjpPEjISv5WaRU9OFeRpok6YctnYmDr5pNlyT2bRjXh0JMhjY6hW+ALEwIH" crossorigin="anonymous">
    
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    
    <link rel="stylesheet" href="{{ asset('css/cliente/carrito.css') }}">
</head>
<body>

<!--  CABECERA -->
<header class="cabecera-pagina">
    <div class="container d-flex align-items-center justify-content-between py-3">
        <!-- Logo y título -->
        <div class="d-flex align-items-center">
            <a href="{{ route('cliente.inicio') }}" class="logo me-3">
                <img src="{{ asset('imagenes/logo1.png') }}" alt="Logo QARAY" style="height: 50px;">
            </a>
            <div>
                <h1 class="text-white fs-5 fw-bold m-0">
                    <i class="fas fa-shield-alt me-2"></i>Todos los datos están protegidos
                </h1>
            </div>
        </div>

        <!-- Botones de navegación -->
        <div>
            <a href="{{ route('cliente.inicio') }}" class="btn btn-nav me-2">
                <i class="fas fa-home me-1"></i>Inicio
            </a>
            <a href="{{ route('cliente.catalogo') }}" class="btn btn-nav">
                <i class="fas fa-arrow-left me-1"></i>Volver al catálogo
            </a>
        </div>
    </div>
</header>

<!-- CONTENEDOR PRINCIPAL -->
<main class="contenedor-principal py-5">
    <div class="container">
        <h2 class="titulo-seccion mb-4"><i class="fas fa-shopping-cart me-2"></i>Mi Carrito de Compras</h2>

        <!-- Opciones de selección -->
        <div class="opciones-seleccion d-flex align-items-center justify-content-between mb-4 p-3 bg-white rounded shadow-sm">
            <label class="seleccion-todo d-flex align-items-center m-0">
                <input type="checkbox" id="checkboxTodo" class="form-check-input me-2" checked>
                <span class="fw-medium">Seleccionar todo (<span id="total-productos">3</span>)</span>
            </label>
            <div class="botones-opciones d-flex gap-2">
                <button class="btn btn-sm btn-opcion activo">Todos (<span id="cont-todos">3</span>)</button>
                <button class="btn btn-sm btn-opcion">Seleccionado (<span id="cont-seleccionados">3</span>)</button>
                <button class="btn btn-sm btn-outline-secondary dropdown-toggle" type="button" data-bs-toggle="dropdown" aria-expanded="false">
                    <i class="fas fa-list"></i>
                </button>
                <ul class="dropdown-menu">
                    <li><a class="dropdown-item" href="#">Actualizar carrito</a></li>
                    <li><a class="dropdown-item text-danger" href="#" data-bs-toggle="modal" data-bs-target="#modalVaciarCarrito">Vaciar carrito</a></li>
                </ul>
            </div>
        </div>

        <!-- CUERPO DEL CARRITO -->
        <div class="cuerpo-carrito row g-4">
            <!-- Lista de productos -->
            <div class="col-lg-8">
                <div class="lista-productos bg-white rounded shadow-sm p-4">
                    <!-- Producto 1 -->
                    <div class="item-producto d-flex align-items-center border-bottom pb-4 mb-4">
                        <input type="checkbox" class="checkbox-producto form-check-input me-3" checked>
                        <div class="imagen-producto me-3">
                            <img src="{{ asset('imagenes/producto1.jpg') }}" alt="Producto" class="rounded" style="width: 80px; height: 80px; object-fit: cover;">
                        </div>
                        <div class="datos-producto flex-grow-1">
                            <h3 class="fs-6 fw-medium mb-1">Cartucho de rodamiento para pedal de bicicleta de montaña y carretera MEROCA, accesorios unisex</h3>
                            <p class="etiqueta-oferta mb-2"><i class="fas fa-fire-alt me-1"></i>OFERTA EXCLUSIVA - Último día</p>
                            <p class="precios m-0">
                                <span class="precio-original text-decoration-line-through text-muted me-2">S/ 55.00</span>
                                <span class="precio-descuento fw-bold text-naranja me-2">S/ 42.00</span>
                                <span class="porcentaje-descuento badge bg-naranja">-24%</span>
                            </p>
                        </div>
                        <div class="cantidad-producto me-3">
                            <label class="d-block small mb-1">Cant.</label>
                            <select class="select-cantidad form-select form-select-sm">
                                <option value="1" selected>1</option>
                                <option value="2">2</option>
                                <option value="3">3</option>
                                <option value="4">4</option>
                                <option value="5">5</option>
                            </select>
                        </div>
                        <div class="acciones-producto">
                            <button class="btn btn-sm btn-eliminar" data-bs-toggle="modal" data-bs-target="#modalEliminarProducto1">
                                <i class="fas fa-trash"></i>
                            </button>
                        </div>
                    </div>

                    <!-- Producto 2 -->
                    <div class="item-producto d-flex align-items-center border-bottom pb-4 mb-4">
                        <input type="checkbox" class="checkbox-producto form-check-input me-3" checked>
                        <div class="imagen-producto me-3">
                            <img src="{{ asset('imagenes/producto2.jpg') }}" alt="Producto" class="rounded" style="width: 80px; height: 80px; object-fit: cover;">
                        </div>
                        <div class="datos-producto flex-grow-1">
                            <h3 class="fs-6 fw-medium mb-1">Gafas - Gafas todoterreno de alta gama aptas para cascos, antilluvio, antirrayos, equipo transfronterizo</h3>
                            <p class="etiqueta-oferta mb-2"><i class="fas fa-fire-alt me-1"></i>OFERTA EXCLUSIVA - Último día</p>
                            <p class="precios m-0">
                                <span class="precio-original text-decoration-line-through text-muted me-2">S/ 75.00</span>
                                <span class="precio-descuento fw-bold text-naranja me-2">S/ 58.00</span>
                                <span class="porcentaje-descuento badge bg-naranja">-23%</span>
                            </p>
                        </div>
                        <div class="cantidad-producto me-3">
                            <label class="d-block small mb-1">Cant.</label>
                            <select class="select-cantidad form-select form-select-sm">
                                <option value="1" selected>1</option>
                                <option value="2">2</option>
                                <option value="3">3</option>
                            </select>
                        </div>
                        <div class="acciones-producto">
                            <button class="btn btn-sm btn-eliminar" data-bs-toggle="modal" data-bs-target="#modalEliminarProducto2">
                                <i class="fas fa-trash"></i>
                            </button>
                        </div>
                    </div>

                    <!-- Producto 3 -->
                    <div class="item-producto d-flex align-items-center">
                        <input type="checkbox" class="checkbox-producto form-check-input me-3" checked>
                        <div class="imagen-producto me-3">
                            <img src="{{ asset('imagenes/producto3.jpg') }}" alt="Producto" class="rounded" style="width: 80px; height: 80px; object-fit: cover;">
                        </div>
                        <div class="datos-producto flex-grow-1">
                            <h3 class="fs-6 fw-medium mb-1">Alimento Engorda - 6mm - Fórmula concentrada para maximizar el peso corporal y la calidad final del pescado</h3>
                            <p class="etiqueta-oferta mb-2"><i class="fas fa-fire-alt me-1"></i>OFERTA EXCLUSIVA - Último día</p>
                            <p class="precios m-0">
                                <span class="precio-original text-decoration-line-through text-muted me-2">S/ 65.00</span>
                                <span class="precio-descuento fw-bold text-naranja me-2">S/ 52.00</span>
                                <span class="porcentaje-descuento badge bg-naranja">-20%</span>
                            </p>
                        </div>
                        <div class="cantidad-producto me-3">
                            <label class="d-block small mb-1">Cant.</label>
                            <select class="select-cantidad form-select form-select-sm">
                                <option value="1" selected>1</option>
                                <option value="2">2</option>
                            </select>
                        </div>
                        <div class="acciones-producto">
                            <button class="btn btn-sm btn-eliminar" data-bs-toggle="modal" data-bs-target="#modalEliminarProducto3">
                                <i class="fas fa-trash"></i>
                            </button>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Resumen del pedido -->
            <div class="col-lg-4">
                <div class="resumen-pedido bg-white rounded shadow-sm p-4 sticky-top" style="top: 20px;">
                    <h2 class="fs-4 fw-bold mb-4 border-bottom pb-2">Resumen del pedido</h2>

                    <div class="fila-resumen d-flex justify-content-between py-2">
                        <span>Total de artículos:</span>
                        <span class="valor fw-medium">S/ 152.00</span>
                    </div>

                    <div class="fila-resumen d-flex justify-content-between py-2">
                        <span>Descuentos:</span>
                        <span class="valor negativo text-danger">- S/ 39.00</span>
                    </div>

                    <div class="fila-resumen d-flex justify-content-between py-2">
                        <span>Cupones y ofertas:</span>
                        <span class="valor negativo text-danger">- S/ 5.00</span>
                    </div>

                    <div class="fila-resumen d-flex justify-content-between py-2 fw-medium text-success">
                        <span>Total ahorrado:</span>
                        <span class="valor">- S/ 44.00</span>
                    </div>

                    <div class="fila-resumen d-flex justify-content-between py-2">
                        <span>Envío:</span>
                        <span class="valor text-success fw-bold">GRATIS</span>
                    </div>

                    <div class="fila-resumen d-flex justify-content-between py-2">
                        <span>Crédito aplicado:</span>
                        <span class="valor negativo text-danger">- S/ 0.00</span>
                    </div>

                    <div class="fila-resumen total-final d-flex justify-content-between py-3 my-3 border-top border-bottom">
                        <span class="fs-5 fw-bold">Total a pagar:</span>
                        <span class="valor total-precio fs-5 fw-bold text-naranja">S/ 113.00</span>
                    </div>

                    <a href="{{ route('cliente.pagos') }}" class="btn btn-pagar w-100 py-3 mb-3">
                        <i class="fas fa-credit-card me-2"></i>Proceder al Pago
                    </a>

                    <p class="seguridad text-center small text-muted m-0">
                        <i class="fas fa-lock me-1"></i> No se te cobrará hasta que se revise el pedido en la tienda
                    </p>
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

<!-- Modal Eliminar Producto 1 -->
<div class="modal fade" id="modalEliminarProducto1" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content border-0 shadow-lg">
            <div class="modal-header cabecera-modal">
                <h5 class="modal-title"><i class="fas fa-trash me-2"></i>Eliminar producto</h5>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Cerrar"></button>
            </div>
            <div class="modal-body p-4">
                <p>¿Estás seguro de que deseas eliminar <strong>Cartucho de rodamiento...</strong> de tu carrito?</p>
            </div>
            <div class="modal-footer border-0 pt-0">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancelar</button>
                <button type="button" class="btn btn-danger">Eliminar</button>
            </div>
        </div>
    </div>
</div>

<!-- Modal Eliminar Producto 2 -->
<div class="modal fade" id="modalEliminarProducto2" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content border-0 shadow-lg">
            <div class="modal-header cabecera-modal">
                <h5 class="modal-title"><i class="fas fa-trash me-2"></i>Eliminar producto</h5>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Cerrar"></button>
            </div>
            <div class="modal-body p-4">
                <p>¿Estás seguro de que deseas eliminar <strong>Gafas - Gafas todoterreno...</strong> de tu carrito?</p>
            </div>
            <div class="modal-footer border-0 pt-0">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancelar</button>
                <button type="button" class="btn btn-danger">Eliminar</button>
            </div>
        </div>
    </div>
</div>

<!-- Modal Eliminar Producto 3 -->
<div class="modal fade" id="modalEliminarProducto3" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content border-0 shadow-lg">
            <div class="modal-header cabecera-modal">
                <h5 class="modal-title"><i class="fas fa-trash me-2"></i>Eliminar producto</h5>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Cerrar"></button>
            </div>
            <div class="modal-body p-4">
                <p>¿Estás seguro de que deseas eliminar <strong>Alimento Engorda - 6mm...</strong> de tu carrito?</p>
            </div>
            <div class="modal-footer border-0 pt-0">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancelar</button>
                <button type="button" class="btn btn-danger">Eliminar</button>
            </div>
        </div>
    </div>
</div>

<!-- Modal Vaciar Carrito -->
<div class="modal fade" id="modalVaciarCarrito" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content border-0 shadow-lg">
            <div class="modal-header cabecera-modal">
                <h5 class="modal-title"><i class="fas fa-exclamation-triangle me-2"></i>Vaciar carrito</h5>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Cerrar"></button>
            </div>
            <div class="modal-body p-4">
                <p>¿Estás seguro de que deseas eliminar TODOS los productos de tu carrito? Esta acción no se puede deshacer.</p>
            </div>
            <div class="modal-footer border-0 pt-0">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancelar</button>
                <button type="button" class="btn btn-danger">Sí, vaciar carrito</button>
            </div>
        </div>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js" 
integrity="sha384-YvpcrYf0tY3lHB60NNkmXc5s9fDVZLESaAA55NDzOxhy9GkcIdslK1eN7N6jIeHz" crossorigin="anonymous"></script>

</body>
</html>