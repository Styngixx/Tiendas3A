<?php
session_start(); // Iniciamos sesión para detectar al usuario
// Definimos una variable simple para JS: true si existe usuario, false si no.
$usuario_logueado = isset($_SESSION['usuario']) ? 'true' : 'false';
?>
<!DOCTYPE html>
<html lang="es">

<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <title>Carrito de Compras - Tiendas 3A</title>
    
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="../../Css/cliente/carrito.css" />

    <script>
        const ESTA_LOGUEADO = <?php echo $usuario_logueado; ?>;
    </script>
</head>

<body class="body">
    <div class="overlay"></div>

    <section class="banner-carrito">
        <div class="banner-contenido">
            <div class="logo-banner">
                <img src="../../Image/logo3A.jpg" alt="Logo Tiendas 3A" />
            </div>
            <div class="bloques-precio">
                <div class="banner-left">
                    <h2>MI CARRITO DE COMPRAS</h2>
                    <p class="slogan">¡Revisa tus productos seleccionados!</p>
                    
                    <?php if ($usuario_logueado == 'true'): ?>
                        <div class="mt-2">
                            <span class="badge bg-success p-2">👤 Conectado como: <?php echo $_SESSION['usuario']; ?></span>
                            <a href="../../php/cliente/logout.php" class="btn btn-sm btn-outline-light ms-2">Cerrar Sesión</a>
                        </div>
                    <?php endif; ?>
                </div>
            </div>
        </div>
    </section>

    <main class="contenido-carrito">
        <div class="contenedor-principal">
            <div class="header-carrito">
                <a href="../../index.php" class="btn-volver">← Seguir Comprando</a>
                <h2 class="titulo-carrito">Resumen de tu Compra</h2>
            </div>

            <div id="lista-carrito" class="lista-productos"></div>

            <div id="carrito-vacio" class="carrito-vacio" style="display: none;">
                <h3>Tu carrito está vacío</h3>
                <p>¡Agrega productos desde nuestra tienda!</p>
                <a href="../../index.php" class="btn-ir-tienda">Ir a la Tienda</a>
            </div>

            <div id="resumen-carrito" class="resumen-total">
                <div class="linea-resumen">
                    <span>Subtotal:</span>
                    <span id="subtotal">S/ 0.00</span>
                </div>
                <div class="linea-resumen">
                    <span>IGV (18%):</span>
                    <span id="igv">S/ 0.00</span>
                </div>
                <div class="linea-resumen total">
                    <span>Total a Pagar:</span>
                    <span id="total">S/ 0.00</span>
                </div>

                <div class="botones-accion">
                    <button id="btn-vaciar" class="btn-vaciar">Vaciar Carrito</button>
                    <button id="btn-pagar" class="btn-pagar">Proceder al Pago</button>
                </div>
            </div>
        </div>
    </main>

    <footer>
        <p>&copy; 2025 Tiendas 3A. Todos los derechos reservados.</p>
    </footer>

    <div class="modal fade" id="authModal" tabindex="-1" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content">
                <div class="modal-header bg-warning">
                    <h5 class="modal-title fw-bold text-dark">🔐 Finalizar Compra</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                
                <div class="modal-body text-center p-4">
                    <p class="mb-4 fs-5">Para procesar tu pedido de forma segura, necesitas identificarte.</p>
                    
                    <div class="d-grid gap-3">
                        <a href="login.html" class="btn btn-orange btn-lg w-100 shadow-sm">
                            Iniciar Sesión
                        </a>
                        
                        <a href="registro.html" class="btn btn-outline-dark btn-lg w-100">
                            Crear Cuenta Nueva
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
    <script src="../../Js/carrito.js"></script>
</body>
</html>