<?php
session_start();
session_destroy(); // Destruye la sesión

// Redirige a la página de donde vino el usuario (Referer)
if(isset($_SERVER['HTTP_REFERER'])) {
    header("Location: " . $_SERVER['HTTP_REFERER']);
} else {
    // Si no hay referencia, manda al index
    header("Location: ../../index.php");
}
exit();
?>