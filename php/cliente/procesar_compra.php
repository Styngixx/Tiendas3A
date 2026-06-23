<?php
session_start();
require_once("../Conexion.php");
header('Content-Type: application/json');

// 1. Validar sesión
if (!isset($_SESSION['usuario'])) {
    echo json_encode(['success' => false, 'message' => 'login_required']);
    exit();
}

// 🟢 VALIDACIÓN DE ROL: Solo 'usuario' puede comprar (Admin no)
if (isset($_SESSION['rol']) && $_SESSION['rol'] !== 'usuario') {
    echo json_encode(['success' => false, 'message' => 'Los administradores no pueden realizar compras.']);
    exit();
}

// 2. Recibir datos del carrito
$input = json_decode(file_get_contents('php://input'), true);
$carrito = $input['carrito'] ?? [];

if (empty($carrito)) {
    echo json_encode(['success' => false, 'message' => 'El carrito está vacío']);
    exit();
}

try {
    $conn = CConexion::ConexionDB();
    $conn->beginTransaction();

    // A. Obtener ID del Usuario
    $stmtUser = $conn->prepare("SELECT id_usuarios FROM usuarios WHERE correo = :correo");
    $stmtUser->execute([':correo' => $_SESSION['usuario']]);
    $userId = $stmtUser->fetchColumn();

    if (!$userId) throw new Exception("Usuario no encontrado.");

    // B. Calcular Total
    $total = 0;
    foreach ($carrito as $item) {
        $total += $item['precio'] * $item['cantidad'];
    }
    $total = $total * 1.18; // IGV

    // C. INSERTAR PEDIDO (Usando RETURNING id_ped para PostgreSQL)
    // Se inserta 'estado' explícitamente o se deja default
    $sqlPedido = "INSERT INTO pedidos (usuario_id, total, fecha, estado) 
                  VALUES (:uid, :total, NOW(), 'completado') 
                  RETURNING id_ped";
    
    $stmtPedido = $conn->prepare($sqlPedido);
    $stmtPedido->execute([':uid' => $userId, ':total' => $total]);
    $pedidoId = $stmtPedido->fetchColumn();

    if (!$pedidoId) throw new Exception("Error al generar el ID del pedido.");

    // D. INSERTAR DETALLES Y ACTUALIZAR STOCK
    $sqlDetalle = "INSERT INTO detalle_pedido (pedido_id, producto_id, cantidad, precio_unitario, subtotal) 
                   VALUES (:pid, :prodId, :cant, :prec, :sub)";
    
    $sqlStock = "UPDATE productos SET stock = stock - :cant 
                 WHERE id_productos = :prodId AND stock >= :cant";

    $stmtDetalle = $conn->prepare($sqlDetalle);
    $stmtStock = $conn->prepare($sqlStock);

    foreach ($carrito as $item) {
        if (!isset($item['id'])) throw new Exception("Producto sin ID detectado.");

        $prodId = $item['id'];
        $precioUnitario = $item['precio'];
        $cantidad = $item['cantidad'];
        $subtotalItem = $precioUnitario * $cantidad;

        // 1. Validar Stock
        $stmtStock->execute([':cant' => $cantidad, ':prodId' => $prodId]);
        if ($stmtStock->rowCount() == 0) {
            throw new Exception("Stock insuficiente para: " . $item['nombre']);
        }

        // 2. Guardar Detalle (Con precio_unitario)
        $stmtDetalle->execute([
            ':pid' => $pedidoId,
            ':prodId' => $prodId,
            ':cant' => $cantidad,
            ':prec' => $precioUnitario,
            ':sub' => $subtotalItem
        ]);
    }

    $conn->commit();
    echo json_encode(['success' => true, 'message' => '¡Pedido registrado con éxito!']);

} catch (Exception $e) {
    if ($conn->inTransaction()) {
        $conn->rollBack();
    }
    echo json_encode(['success' => false, 'message' => 'Error: ' . $e->getMessage()]);
}
?>