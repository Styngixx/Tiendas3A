<?php
session_start();
header('Content-Type: application/json');

// Devuelve verdadero si hay usuario, falso si no
echo json_encode([
    'logueado' => isset($_SESSION['usuario'])
]);
?>