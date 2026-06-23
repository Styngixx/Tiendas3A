<?php
session_start();
include("../Conexion.php"); 
$conn = CConexion::ConexionDB();

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    // Evitar advertencias de clave no definida al acceder a $_POST
    $correo   = isset($_POST['correo']) ? $_POST['correo'] : '';
    $password = isset($_POST['password']) ? $_POST['password'] : '';
    $mensaje = "Usuario o contraseña incorrectos."; // Mensaje por defecto

    try {
        // Consulta para obtener todos los datos del usuario
        $stmt = $conn->prepare("SELECT * FROM usuarios WHERE correo = :correo");
        $stmt->execute([':correo' => $correo]);
        $usuario = $stmt->fetch(PDO::FETCH_ASSOC);

        if ($usuario && password_verify($password, $usuario['contrasena'])) {
            
            // 1. Crear variables de Sesión
            $_SESSION['usuario'] = $usuario['correo'];
            $_SESSION['rol']     = $usuario['rol'];
            
            // 2. LÓGICA DE REDIRECCIÓN
            if ($usuario['rol'] == 'admin') {
                header("Location: ../../admin/panel.html");
            } else {
                header("Location: ../../index.php");
            }
            // 🛑 SIEMPRE USAR exit() DESPUÉS DE header() para detener la ejecución.
            exit(); 
            
        } else {
            // Si las credenciales fallan, se mantiene el mensaje por defecto
            // (La variable $mensaje ya está definida arriba)
        }
    } catch (PDOException $e) {
        $mensaje = "Error de base de datos: " . $e->getMessage();
    }
    
    // 3. Mostrar mensaje de error SOLO si no hubo redirección exitosa
    echo $mensaje;
}
// Nota: Para mejorar la experiencia de usuario, este mensaje de error 
// debería mostrarse DE VUELTA en login.html usando la URL o variables de sesión.

?>