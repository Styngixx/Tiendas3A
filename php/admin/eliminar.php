<?php
include("../Conexion.php"); // ajusta según tu estructura

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $id = $_POST['id'];

    try {
        $conn = CConexion::ConexionDB();

        $sql = "DELETE FROM productos WHERE id_productos = :id";
        $stmt = $conn->prepare($sql);
        $stmt->execute([':id' => $id]);

        if ($stmt->rowCount() > 0) {
            echo "✅ Producto eliminado correctamente.";
        } else {
            echo "❌ No se encontró ningún producto con ese ID.";
        }

    } catch (PDOException $e) {
        echo "❌ Error al eliminar: " . $e->getMessage();
    }
}
?>