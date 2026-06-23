<?php
// ACTIVAR REPORTES DE ERROR PARA VER SI PHP FALLA
error_reporting(E_ALL);
ini_set('display_errors', 1);

include("../Conexion.php");

try {
    $conn = CConexion::ConexionDB();
} catch (Exception $e) {
    die("<div class='alert alert-danger'>❌ Error crítico de conexión: " . $e->getMessage() . "</div>");
}

// CONSULTA BLINDADA (Usa LEFT JOIN para mostrar pedidos aunque les falten datos)
$sql = "SELECT 
            p.id_ped, 
            p.fecha, 
            COALESCE(u.nombre, 'Usuario Desconocido') as cliente, 
            p.total, 
            COALESCE(dp.cantidad, 0) as cantidad, 
            COALESCE(dp.precio_unitario, 0) as precio_unitario, 
            COALESCE(dp.subtotal, 0) as subtotal,
            COALESCE(pr.nombre, 'Producto Borrado') as producto
        FROM pedidos p
        LEFT JOIN usuarios u ON p.usuario_id = u.id_usuarios
        LEFT JOIN detalle_pedido dp ON p.id_ped = dp.pedido_id
        LEFT JOIN productos pr ON dp.producto_id = pr.id_productos
        ORDER BY p.fecha DESC, p.id_ped DESC";

$pedidos = [];
$mensaje_debug = "";

try {
    $stmt = $conn->query($sql);
    $pedidos = $stmt->fetchAll(PDO::FETCH_ASSOC);
    
    if (count($pedidos) == 0) {
        // Verificar si la tabla está realmente vacía
        $check = $conn->query("SELECT COUNT(*) FROM pedidos")->fetchColumn();
        $mensaje_debug = "La consulta corrió bien, pero hay 0 resultados. Registros reales en tabla 'pedidos': $check";
    }
} catch (PDOException $e) {
    $mensaje_debug = "❌ ERROR SQL: " . $e->getMessage();
}
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Reporte de Pedidos (Debug)</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light p-5">
    <h1 class="text-center mb-4 text-warning">📋 Reporte General de Pedidos</h1>
    
    <?php if ($mensaje_debug): ?>
        <div class="alert alert-info text-center fw-bold">
            🔎 ESTADO DEL SISTEMA: <?php echo $mensaje_debug; ?>
        </div>
    <?php endif; ?>

    <div class="table-responsive shadow-lg bg-white rounded">
        <table class="table table-hover table-bordered mb-0">
            <thead class="table-dark">
                <tr>
                    <th>ID</th>
                    <th>Fecha</th>
                    <th>Cliente</th>
                    <th>Producto</th>
                    <th>Cant.</th>
                    <th>Precio U.</th>
                    <th>Subtotal</th>
                    <th>Total Pedido</th>
                </tr>
            </thead>
            <tbody>
                <?php if (empty($pedidos)): ?>
                    <tr><td colspan="8" class="text-center p-5">📭 No hay datos para mostrar.</td></tr>
                <?php else: ?>
                    <?php 
                    $ultimo_id = 0; 
                    foreach ($pedidos as $row): 
                        $es_nuevo = ($ultimo_id != $row['id_ped']);
                    ?>
                    <tr class="<?php echo $es_nuevo ? 'table-secondary border-top border-dark' : ''; ?>">
                        <td class="fw-bold"><?php echo $es_nuevo ? $row['id_ped'] : ''; ?></td>
                        <td><?php echo $es_nuevo ? date("d/m/Y H:i", strtotime($row['fecha'])) : ''; ?></td>
                        <td><?php echo $es_nuevo ? htmlspecialchars($row['cliente']) : ''; ?></td>
                        <td><?php echo htmlspecialchars($row['producto']); ?></td>
                        <td><?php echo $row['cantidad']; ?></td>
                        <td>S/ <?php echo number_format((float)$row['precio_unitario'], 2); ?></td>
                        <td>S/ <?php echo number_format((float)$row['subtotal'], 2); ?></td>
                        <td class="fw-bold text-success">
                            <?php echo $es_nuevo ? 'S/ ' . number_format((float)$row['total'], 2) : ''; ?>
                        </td>
                    </tr>
                    <?php 
                        $ultimo_id = $row['id_ped']; 
                    endforeach; 
                    ?>
                <?php endif; ?>
            </tbody>
        </table>
    </div>
    <div class="text-center mt-4">
        <a href="../../admin/panel.html" class="btn btn-primary">Volver al Panel</a>
    </div>
</body>
</html>