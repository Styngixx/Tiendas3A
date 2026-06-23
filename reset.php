<?php
include("php/Conexion.php");
$conn = CConexion::ConexionDB();

if ($_SERVER["REQUEST_METHOD"] == "GET" && isset($_GET['token'])) {
    $token = $_GET['token'];

    // Verificar si el token es válido y no ha expirado
    $stmt = $conn->prepare("SELECT id_usuarios FROM usuarios WHERE token = :token AND expira > NOW()");
    $stmt->execute([':token' => $token]);
    $usuario = $stmt->fetch(PDO::FETCH_ASSOC);

    if ($usuario) {
        // Mostrar formulario para nueva contraseña
        ?>
        <!DOCTYPE html>
        <html lang="es">
        <head>
            <meta charset="UTF-8">
            <title>Restablecer contraseña</title>
            <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
        </head>
        <body class="bg-light d-flex align-items-center justify-content-center vh-100">
            <div class="card p-4 shadow-lg" style="max-width:400px;">
                <h3 class="mb-3 text-center">Nueva contraseña</h3>
                <form method="POST" action="reset.php">
                    <input type="hidden" name="token" value="<?php echo htmlspecialchars($token); ?>">
                    <div class="mb-3">
                        <label for="nueva" class="form-label">Contraseña nueva</label>
                        <input type="password" name="nueva" id="nueva" class="form-control" required>
                    </div>
                    <button type="submit" class="btn btn-success w-100">Guardar</button>
                </form>
            </div>
        </body>
        </html>
        <?php
    } else {
        echo "❌ Token inválido o vencido.";
    }
}

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $token = $_POST['token'];
    $nueva = password_hash($_POST['nueva'], PASSWORD_DEFAULT);

    // Buscar usuario por token válido
    $stmt = $conn->prepare("SELECT id_usuarios FROM usuarios WHERE token = :token AND expira > NOW()");
    $stmt->execute([':token' => $token]);
    $usuario = $stmt->fetch(PDO::FETCH_ASSOC);

    if ($usuario) {
        // Actualizar contraseña y limpiar token
        $update = $conn->prepare("UPDATE usuarios 
                                  SET contrasena = :contrasena, token = NULL, expira = NULL 
                                  WHERE id_usuarios = :id");
        $update->execute([
            ':contrasena' => $nueva,
            ':id' => $usuario['id_usuarios']
        ]);

        echo "✅ Contraseña restablecida correctamente. <a href='usuario/Websites/login.html'>Ir al login</a>";
    } else {
        echo "❌ Token inválido o vencido.";
    }
}
?>