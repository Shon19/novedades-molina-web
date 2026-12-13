<?php
include 'conexion.php';
$conexion->exec("TRUNCATE TABLE usuario");
echo " | Registros borrados";
?>
