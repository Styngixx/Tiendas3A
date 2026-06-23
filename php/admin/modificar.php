<?php
include("../Conexion.php"); 

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $id          = $_POST['id'];
    $nombre      = $_POST['nombre'];
    $descripcion = $_POST['descripcion'];
    $precio      = $_POST['precio'];
    $stock       = $_POST['stock'];
    $categoria   = $_POST['categoria'] ?? null; 

    // --- Lógica de Subida de Archivos para Modificación ---
    
    $imagen_nombre_db = null; // Inicializamos como NULL para usar COALESCE si no hay subida
    $error_subida = ""; 

    // 🟢 Verificar si se subió un archivo (el campo es 'imagen' en $_FILES)
    if (isset($_FILES['imagen']) && $_FILES['imagen']['error'] === UPLOAD_ERR_OK) {
        
        $nombre_archivo_subido = $_FILES['imagen']['name'];
        $archivo_temporal = $_FILES['imagen']['tmp_name'];
        
        // Definir la RUTA ABSOLUTA SEGURA (Ajusta /Proyecto_Web/ si es necesario)
        $directorio_destino = $_SERVER['DOCUMENT_ROOT'] . "/Proyecto_Web/Image/"; 
        $ruta_final = $directorio_destino . basename($nombre_archivo_subido);

        // Intentar mover el archivo
        if (move_uploaded_file($archivo_temporal, $ruta_final)) {
            // Éxito: Usar el nuevo nombre del archivo
            $imagen_nombre_db = $nombre_archivo_subido;
        } else {
            // Fallo: Registrar error, pero el UPDATE continuará usando la imagen actual
            $error_subida = "⚠️ Error al mover la imagen. Revise la ruta y permisos: " . htmlspecialchars($ruta_final);
        }
    } 
    // Si no se subió un archivo o falló, $imagen_nombre_db sigue siendo null, lo que hará que COALESCE mantenga la imagen vieja.

    try {
        $conn = CConexion::ConexionDB();
        
        // 🟢 PREPARAR VALORES FINALES PARA SQL
        // Usamos la imagen subida si existe, si no, pasamos NULL para que COALESCE mantenga el valor anterior
        $imagen_final = $imagen_nombre_db;
        
        // 🟢 PREPARAR VALORES PARA COALESCE: Si el campo está vacío, pasamos NULL a SQL para que COALESCE lo ignore.
        $nombre_final = $nombre !== "" ? $nombre : null;
        $descripcion_final = $descripcion !== "" ? $descripcion : null;
        $precio_final = $precio !== "" ? $precio : null;
        $stock_final = $stock !== "" ? $stock : null;
        $categoria_final = $categoria !== "" ? $categoria : null;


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
            ':imagen'      => $imagen_final, // Puede ser el nuevo nombre o NULL
            ':categoria'   => $categoria_final
        ]);

        $mensaje = "✅ Producto modificado correctamente.";
        if (!empty($error_subida)) {
            $mensaje .= "<br>" . $error_subida;
        }
        echo $mensaje;
        
    } catch (PDOException $e) {
        echo "❌ Error al modificar: " . $e->getMessage();
    }
}
?>