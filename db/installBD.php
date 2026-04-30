<?php
function instalarBD()
{
    require 'config/config.php';

    try {
        $conexion = new PDO("mysql:host=$host", $usuario, $pwd);
        $conexion->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

        $sql = file_get_contents(__DIR__ . '/reserva_hoteles.sql');

        $conexion->exec($sql);
    } catch (PDOException $e) {
        die("Error en la instalación: " . $e->getMessage());
    }
}
