<?php
include("php/Conexion.php");
$conn = CConexion::ConexionDB();

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $correo = $_POST['correo'];

    $stmt = $conn->prepare("SELECT * FROM usuarios WHERE correo = :correo");
    $stmt->execute([':correo' => $correo]);
    $usuario = $stmt->fetch(PDO::FETCH_ASSOC);

    if ($usuario) {
        // Generar token único
        $token = bin2hex(random_bytes(16));
        $expira = date("Y-m-d H:i:s", strtotime("+1 hour"));

        // Guardar token y expiración en la BD
        $update = $conn->prepare("UPDATE usuarios SET token = :token, expira = :expira WHERE correo = :correo");
        $update->execute([':token' => $token, ':expira' => $expira, ':correo' => $correo]);

        // En un proyecto real aquí enviarías un correo con PHPMailer
        echo "✅ Se envió un enlace de recuperación a tu correo.<br>";
        echo "🔗 Link de prueba: <a href='reset.php?token=$token'>Restablecer contraseña</a>";
    } else {
        echo "❌ Correo no registrado.";
    }
}
?>