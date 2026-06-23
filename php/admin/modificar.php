<?php
include("../Conexion.php");

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    // Capturamos asegurando que si no existen queden vacíos
    $id          = $_POST['id'] ?? null;
    $nombre      = $_POST['nombre'] ?? '';
    $descripcion = $_POST['descripcion'] ?? '';
    $precio      = $_POST['precio'] ?? '';
    $stock       = $_POST['stock'] ?? '';
    $categoria   = $_POST['categoria'] ?? null;

    // --- Lógica de Subida de Archivos para Modificación ---
    $imagen_nombre_db = null; // Inicializamos como NULL para usar COALESCE si no hay subida
    $error_subida = "";

    // 🟢 Verificar si se subió un archivo (el campo es 'imagen' en $_FILES)
    if (isset($_FILES['imagen']) && $_FILES['imagen']['error'] === UPLOAD_ERR_OK) {
        
        $nombre_archivo_subido = $_FILES['imagen']['name'];
        $archivo_temporal = $_FILES['imagen']['tmp_name'];
        
        // ✅ SOLUCIÓN: Ruta relativa segura idéntica a la de insertar_prod.php
        $directorio_destino = realpath(__DIR__ . "/../../") . "/Image/"; 
        $ruta_final = $directorio_destino . basename($nombre_archivo_subido);

        // Crear carpeta si no existe por si acaso
        if (!is_dir($directorio_destino)) {
            mkdir($directorio_destino, 0755, true);
        }

        // Intentar mover el archivo
        if (move_uploaded_file($archivo_temporal, $ruta_final)) {
            $imagen_nombre_db = $nombre_archivo_subido;
        } else {
            $error_subida = "⚠️ Error al mover la imagen. Revise los permisos en: " . htmlspecialchars($ruta_final);
        }
    } 

    try {
        $conn = CConexion::ConexionDB();
        
        // 🟢 PREPARAR VALORES PARA COALESCE: Si el campo está vacío, pasamos NULL a SQL para que COALESCE lo ignore.
        $nombre_final = $nombre !== "" ? $nombre : null;
        $descripcion_final = $descripcion !== "" ? $descripcion : null;
        $precio_final = $precio !== "" ? $precio : null;
        $stock_final = $stock !== "" ? $stock : null;
        $categoria_final = $categoria !== "" ? $categoria : null;
        $imagen_final = $imagen_nombre_db; // Puede ser el nuevo nombre o NULL

        $sql = "UPDATE productos SET 
                    nombre = COALESCE(:nombre, nombre),
                    descripcion = COALESCE(:descripcion, descripcion),
                    precio = COALESCE(:precio, precio),
                    stock = COALESCE(:stock, stock),
                    imagen = COALESCE(:imagen, imagen),
                    categoria = COALESCE(:categoria, categoria)
                WHERE id_productos = :id";

        $stmt = $conn->prepare($sql);
        $stmt->execute([
            ':id'          => $id,
            ':nombre'      => $nombre_final,
            ':descripcion' => $descripcion_final,
            ':precio'      => $precio_final,
            ':stock'       => $stock_final,
            ':imagen'      => $imagen_final,
            ':categoria'   => $categoria_final
        ]);

        // ✅ VALIDACIÓN REAL: rowCount nos dice si de verdad se alteró la tabla
        if ($stmt->rowCount() > 0) {
            $mensaje = "✅ Producto modificado correctamente en la base de datos.";
        } else {
            // Si entra aquí, es porque el ID no existe o le diste guardar sin cambiar ningún texto
            $mensaje = "ℹ️ No se realizaron cambios. (Verifica si el ID '$id' es correcto o si cambiaste algún campo).";
        }

        if (!empty($error_subida)) {
            $mensaje .= "<br>" . $error_subida;
        }
        echo $mensaje;
        
    } catch (PDOException $e) {
        echo "❌ Error al modificar: " . $e->getMessage();
    }
}
?>