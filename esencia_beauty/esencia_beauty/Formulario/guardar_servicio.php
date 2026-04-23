<?php
include('../Conexion/conexion.php');

$nombre = $_POST['nombre'];
$precio = $_POST['precio'];
$duracion = $_POST['duracion'];

$sql = "INSERT INTO servicios (nombre, precio, duracion)
        VALUES ('$nombre', '$precio', '$duracion')";

if ($conn->query($sql) === TRUE) {
    echo "Servicio guardado correctamente";
} else {
    echo "Error: " . $conn->error;
}

$conn->close();
?>