<?php
session_start();
require_once("php/Conexion.php");
$conn = CConexion::ConexionDB();

$usuario_logueado = isset($_SESSION['usuario']) ? 'true' : 'false';
$es_admin = (isset($_SESSION['rol']) && $_SESSION['rol'] === 'admin');

$sqlCat = "SELECT DISTINCT categoria FROM productos ORDER BY categoria"; 
$categorias = $conn->query($sqlCat)->fetchAll(PDO::FETCH_COLUMN);
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <title>Tiendas 3A - Catálogo</title>
    
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;600;800&display=swap" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="Css/cliente/style.css" rel="stylesheet"> 
    
    <style>
        .user-controls { position: absolute; top: 20px; right: 30px; z-index: 1000; }
        .btn-floating-admin {
            position: fixed; bottom: 30px; right: 30px; z-index: 9999;
            background-color: #212529; color: #ffc107 !important;
            border: 2px solid #ffc107; border-radius: 50px; padding: 10px 20px;
            font-weight: bold; text-decoration: none; box-shadow: 0 4px 15px rgba(0,0,0,0.4);
            transition: 0.3s; display: flex; align-items: center; gap: 8px;
        }
        .btn-floating-admin:hover { transform: scale(1.05); background-color: #000; }
        @media (max-width: 768px) { .user-controls { position: relative; top: 0; right: 0; text-align: center; margin-bottom: 15px; } }
    </style>

    <script>
        const ESTA_LOGUEADO = <?php echo $usuario_logueado; ?>;
    </script>
</head>

<body class="body">
<div class="overlay"></div>

<section class="banner-smirnoff position-relative">
    
    <div class="user-controls">
        <?php if ($usuario_logueado == 'true'): ?>
            <div class="d-flex align-items-center gap-2 justify-content-center">
                <span class="badge bg-light text-dark p-2 border shadow-sm">👤 <?php echo htmlspecialchars($_SESSION['usuario']); ?></span>
                <a href="php/cliente/logout.php" class="btn btn-sm btn-danger rounded-pill px-3">Salir</a>
            </div>
        <?php else: ?>
            <div class="btn-group shadow-sm rounded-pill overflow-hidden">
                <a href="usuario/Websites/login.html" class="btn btn-warning text-dark fw-bold px-3">Ingresar</a>
                <a href="usuario/Websites/registro.html" class="btn btn-light fw-bold px-3">Registro</a>
            </div>
        <?php endif; ?>
    </div>

    <div class="banner-contenido">
        <div class="logo-banner">
            <img src="Image/logo3A.jpg" alt="Logo" />
        </div>
        
        <div class="banner-center-text">
            <h2>TIENDAS 3A</h2>
            <p class="slogan">HARD DISCOUNT</p>
        </div>
    </div>
</section>

<?php if ($es_admin): ?>
    <a href="admin/panel.html" class="btn-floating-admin"><span>⚙️</span> Panel</a>
<?php endif; ?>

<main class="contenido container-fluid px-4 mt-4" style="max-width: 1600px;">
    
    <section class="banner mb-5 rounded-4 overflow-hidden shadow-sm">
        <img src="Image/fondo.jpg" alt="Ofertas" class="w-100 object-fit-cover" style="height: 350px;" />
    </section>

    <section class="categorias-nav mb-5">
        <h3 class="titulo-seccion text-center mb-4 text-uppercase fw-bold text-orange">Nuestras Secciones</h3>
        <div class="grid-categorias">
            <a href="#comidas" class="categoria-card cat-comidas big-card">
                <div class="icon-box"><img src="Image/comidas.jpg" alt="Comidas"></div>
                <span>Comidas</span>
            </a>
            <a href="#bebidas" class="categoria-card cat-bebidas big-card">
                <div class="icon-box"><img src="Image/bebidas.png" alt="Bebidas"></div>
                <span>Bebidas</span>
            </a>
            <a href="#promociones" class="categoria-card cat-promociones big-card">
                <div class="icon-box"><img src="Image/descuentos.png" alt="Ofertas"></div>
                <span>Ofertas</span>
            </a>
            <a href="#mascota" class="categoria-card cat-mascota big-card">
                <div class="icon-box"><img src="Image/mascotas.png" alt="Mascotas"></div>
                <span>Mascotas</span>
            </a>
            <a href="#detergente" class="categoria-card cat-limpieza big-card">
                <div class="icon-box"><img src="Image/detergentes.png" alt="Limpieza"></div>
                <span>Limpieza</span>
            </a>
        </div>
    </section>
    
    <div class="contenedor-carrito text-end sticky-top" style="top: 20px; z-index: 90;">
        <a href="usuario/Websites/carrito.php" class="btn-carrito btn shadow-sm">🛒 Tu Carrito</a>
    </div>

    <?php foreach ($categorias as $cat): ?>
        <?php
        $stmt = $conn->prepare("SELECT * FROM productos WHERE categoria = :cat");
        $stmt->execute([':cat' => $cat]);
        $productos = $stmt->fetchAll(PDO::FETCH_ASSOC);
        ?>

        <section id="<?php echo strtolower(htmlspecialchars($cat)); ?>" class="mb-5 pt-5 section-scroll">
            <div class="d-flex align-items-center mb-3">
                <h3 class="text-capitalize text-orange fw-bold m-0 me-3" style="font-size: 1.8rem;">
                    <?php echo ucfirst($cat); ?>
                </h3>
                <div class="flex-grow-1 border-bottom border-2 opacity-25"></div>
            </div>
            
            <div class="row row-cols-2 row-cols-md-3 row-cols-lg-4 row-cols-xl-5 row-cols-xxl-6 g-3">
                <?php foreach ($productos as $prod): ?>
                    <div class="col">
                        <div class="card h-100 producto-card border-0 shadow-sm">
                            <div class="p-3 text-center position-relative">
                                <img src="Image/<?php echo htmlspecialchars($prod['imagen']); ?>" class="card-img-top producto-img" alt="Prod">
                                <?php if($prod['stock'] < 5): ?>
                                    <span class="badge bg-danger position-absolute top-0 start-0 m-2" style="font-size: 0.6rem;">¡Últimos!</span>
                                <?php endif; ?>
                            </div>
                            
                            <div class="card-body p-2 d-flex flex-column text-center">
                                <h6 class="card-title fw-bold text-dark text-truncate mb-1" title="<?php echo htmlspecialchars($prod['nombre']); ?>" style="font-size: 0.9rem;">
                                    <?php echo htmlspecialchars($prod['nombre']); ?>
                                </h6>
                                <p class="card-text text-muted text-truncate mb-2" style="font-size: 0.75rem;">
                                    <?php echo htmlspecialchars($prod['descripcion']); ?>
                                </p>
                                <p class="fw-bold text-orange mb-2 precio" style="font-size: 1.1rem;">S/ <?php echo number_format($prod['precio'], 2); ?></p> 
                                
                                <div class="mt-auto w-100"> 
                                    <div class="contador d-flex justify-content-center align-items-center gap-1 mb-2 bg-light rounded-pill py-1">
                                        <button class="btn-menos btn-mini" disabled>-</button>
                                        
                                        <span class="cantidad fw-bold" style="font-size: 0.85rem; width: 20px;">0</span>
                                        
                                        <button class="btn-mas btn-mini">+</button>
                                    </div>
                                    <button class="btn btn-orange btn-sm w-100 rounded-3 btn-agregar fw-semibold" 
                                            data-id="<?php echo $prod['id_productos']; ?>" 
                                            style="font-size: 0.85rem; padding: 6px;"
                                            disabled>Agregar</button>
                                </div>
                            </div>
                        </div>
                    </div>
                <?php endforeach; ?>
            </div>
        </section>
    <?php endforeach; ?>
</main>

<footer class="mt-5 py-4 text-center bg-white border-top">
    <p class="m-0 text-muted small">&copy; 2025 Tiendas 3A.</p>
</footer>

<div class="modal fade" id="modalLoginRequerido" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content border-0 shadow rounded-4">
            <div class="modal-header bg-warning border-0 rounded-top-4">
                <h5 class="modal-title fw-bold text-dark">🔐 Iniciar Sesión</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body text-center p-4">
                <p class="mb-4 text-muted small">Necesitas identificarte para comprar.</p>
                <div class="d-grid gap-2">
                    <a href="usuario/Websites/login.html" class="btn btn-warning fw-bold text-dark rounded-pill">Ingresar</a>
                    <a href="usuario/Websites/registro.html" class="btn btn-outline-dark rounded-pill">Crear Cuenta</a>
                </div>
            </div>
        </div>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
<script src="Js/carrito.js"></script>
<script src="Js/contador.js"></script>
</body>
</html>