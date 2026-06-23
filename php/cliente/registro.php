<?php
include("../Conexion.php");

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $nombre = $_POST["nombre"];
    $correo = $_POST["correo"];
    $password = $_POST["password"];

    // Hashear contraseña
    $hash = password_hash($password, PASSWORD_DEFAULT);
    $rol = 'usuario';

    try {
        $conn = CConexion::ConexionDB();
        $sql = "INSERT INTO usuarios (nombre, correo, contrasena, rol) 
                VALUES (:nombre, :correo, :contrasena, :rol)";
        $stmt = $conn->prepare($sql);
        $stmt->bindParam(':nombre', $nombre);
        $stmt->bindParam(':correo', $correo);
        $stmt->bindParam(':contrasena', $hash);
        $stmt->bindParam(':rol', $rol);

        $stmt->execute();

        header("Location: ../../usuario/Websites/login.html?registro=ok");
        exit();
    } catch (PDOException $e) {
        echo "Error al registrar usuario: " . $e->getMessage();
    }
}
?>