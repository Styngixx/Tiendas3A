<?php
class CConexion {
    public static function ConexionDB(){
        // DATOS DE ALWAYSDATA
        $host = "postgresql-styngixx.alwaysdata.net";
        $port = "5432";
        $dbname = "styngixx_3atienda"; 
        $username = "styngixx"; 
        $password = "Chap04!"; 

        try {
            $conn = new PDO("pgsql:host=$host;port=$port;dbname=$dbname", $username, $password);
            $conn->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
            return $conn;
        } catch (PDOException $e) {
            die("Error de conexión: " . $e->getMessage());
        }
    }
}
?>