<?php
// Incluye el archivo de conexión (asumiendo que insertar_prod.php está en /php/admin/)
include("../Conexion.php"); 

// Verificar si la solicitud es de tipo POST
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    
    // Recoger variables POST
    $nombre      = $_POST['nombre'];
    $descripcion = $_POST['descripcion'];
    $precio      = $_POST['precio'];
    $stock       = $_POST['stock'];
    $categoria   = $_POST['categoria'];

    // Inicializar conexión
    $conn = CConexion::ConexionDB();

    // -------------------------------------------------------------
    // Lógica de Subida y Manejo de Archivos
    // -------------------------------------------------------------
    
    $imagen_nombre_db = "default.png"; // Valor inicial por defecto
    $error_subida = ""; // Para capturar mensajes de error de subida

    // 🟢 1. Verificar si se subió un archivo (el campo se llama 'imagen' en $_FILES)
    if (isset($_FILES['imagen']) && $_FILES['imagen']['error'] === UPLOAD_ERR_OK) {
        
        // __DIR__ detecta la ruta actual del archivo.
        // dirname(__DIR__, 2) nos sube 2 niveles hacia atrás (sale de 'admin' y sale de 'php')
        // y luego concatenamos la carpeta '/Image/' con su slash final.
        $directorio_destino = dirname(__DIR__, 2) . '/Image/';
        
        $archivo_temporal = $_FILES['imagen']['tmp_name'];
        
        // 🟢 2. Definir la RUTA ABSOLUTA SEGURA (Cambia 'Proyecto_Web' si tu carpeta tiene otro nombre)
        $directorio_destino = $_SERVER['DOCUMENT_ROOT'] . "/Proyecto_Web/Image/"; 
        $ruta_final = $directorio_destino . basename($nombre_archivo_subido);

        // 🟢 3. Intentar mover el archivo
        if (move_uploaded_file($archivo_temporal, $ruta_final)) {
            // Éxito: Usar el nombre real del archivo para la DB
            $imagen_nombre_db = $nombre_archivo_subido;
        } else {
            // Fallo al mover (típicamente por permisos o ruta absoluta incorrecta)
            $error_subida = "⚠️ Error al mover la imagen. Revise la ruta y permisos: " . htmlspecialchars($ruta_final);
        }
    } else if (isset($_FILES['imagen']) && $_FILES['imagen']['error'] !== UPLOAD_ERR_NO_FILE) {
        // Captura otros errores de subida
        $error_subida = "❌ Error en la subida del archivo. Código de error: " . $_FILES['imagen']['error'];
    }
    
    // -------------------------------------------------------------
    // Inserción en Base de Datos
    // -------------------------------------------------------------
    
    try {
        $sql = "INSERT INTO productos (nombre, descripcion, precio, stock, imagen, categoria)
                VALUES (:nombre, :descripcion, :precio, :stock, :imagen, :categoria)";
        $stmt = $conn->prepare($sql);
        
        $stmt->execute([
            ':nombre'      => $nombre,
            ':descripcion' => $descripcion,
            ':precio'      => $precio,
            ':stock'       => $stock,
            ':imagen'      => $imagen_nombre_db, // Nombre del archivo o 'default.png'
            ':categoria'   => $categoria
        ]);

        // -------------------------------------------------------------
        // Mensaje de Resultado (Mostrado en el modal)
        // -------------------------------------------------------------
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