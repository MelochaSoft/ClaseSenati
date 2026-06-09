<?php
    $server = 'localhost';
    $db = 'caf_dan';
    $user = 'root';
    $clave ='';

    try {
        $conexion = new PDO ("mysql:host=$server; dbname=$db; charset=utf8", $user, $clave);
        $conexion->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
        echo "Conexión exitosa";

    } catch (PDOException $e) {
         echo "Error de conexión: " .$e->getMessage();
    }
?>