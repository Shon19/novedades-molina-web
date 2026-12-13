<?php
    include 'conexion.php';

    $id = $_POST['id'];
    $nuevoNombre = $_POST['nombre'];

    $sql = "UPDATE usuario SET nombre = :nombre WHERE noUsuario = :id";

    $stmt = $conexion->prepare($sql);
    $stmt->bindParam(':nombre', $nuevoNombre);
    $stmt->bindParam(':id', $id);

    $stmt->execute();
    echo "Usuario actualizado";
?>
