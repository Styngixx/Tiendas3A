<?php
// Incluye el archivo de conexión
include("../Conexion.php"); 

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    // Variables POST
    $nombre      = $_POST['nombre'];
    $descripcion = $_POST['descripcion'];
    $precio      = $_POST['precio'];
    $stock       = $_POST['stock'];
    $categoria   = $_POST['categoria'];

    $conn = CConexion::ConexionDB();

    // -------------------------------
    // Subida de archivo
    // -------------------------------
    $imagen_nombre_db = "default.png"; 
    $error_subida = "";

// ... (resto de tu código anterior)

    if (isset($_FILES['imagen']) && $_FILES['imagen']['error'] === UPLOAD_ERR_OK) {
        $archivo_temporal = $_FILES['imagen']['tmp_name'];
        $nombre_archivo_subido = $_FILES['imagen']['name']; 

        // ✅ SOLUCIÓN: Subimos niveles dinámicamente desde la ubicación de este archivo
        // __DIR__ es la carpeta actual. /../../ nos saca de 'php/admin' al revés directo a la raíz del proyecto.
        $directorio_destino = realpath(__DIR__ . "/../../") . "/Image/";
        $ruta_final = $directorio_destino . basename($nombre_archivo_subido);

        // Crear carpeta si no existe
        if (!is_dir($directorio_destino)) {
            mkdir($directorio_destino, 0755, true);
        }

        if (move_uploaded_file($archivo_temporal, $ruta_final)) {
            $imagen_nombre_db = $nombre_archivo_subido;
        } else {
            $error_subida = "⚠️ Error al mover la imagen. Revise los permisos en: " . htmlspecialchars($ruta_final);
        }
    }

// ... (sigue tu código de inserción SQL de la misma manera)

    // -------------------------------
    // Inserción en DB
    // -------------------------------
    try {
        $sql = "INSERT INTO productos (nombre, descripcion, precio, stock, imagen, categoria)
                VALUES (:nombre, :descripcion, :precio, :stock, :imagen, :categoria)";
        $stmt = $conn->prepare($sql);
        $stmt->execute([
            ':nombre'      => $nombre,
            ':descripcion' => $descripcion,
            ':precio'      => $precio,
            ':stock'       => $stock,
            ':imagen'      => $imagen_nombre_db,
            ':categoria'   => $categoria
        ]);

        if (empty($error_subida)) {
            echo "✅ Producto insertado correctamente. Imagen guardada como: " . htmlspecialchars($imagen_nombre_db);
        } else {
            echo "✅ Producto insertado en DB con éxito, pero la subida falló.<br>" . $error_subida;
        }
    } catch (PDOException $e) {
        echo "❌ Error al insertar en DB: " . $e->getMessage();
    }
}
?>
