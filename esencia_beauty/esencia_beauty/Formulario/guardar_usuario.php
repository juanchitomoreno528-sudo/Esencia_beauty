<?php
session_start();
include("../Conexion/conexion.php");

$nombre = $_POST['nombre'];
$correo = $_POST['correo'];
$telefono = $_POST['telefono']; 
$contrasena = $_POST['contrasena'];

/* Insertar usuario */
$sql = "INSERT INTO usuarios (nombre, correo, telefono, contrasena)
        VALUES ('$nombre', '$correo', '$telefono', '$contrasena')";

if ($conn->query($sql)) {

    $id_usuario = $conn->insert_id;

    $_SESSION['id_usuario'] = $id_usuario;
    $_SESSION['nombre'] = $nombre;

    header("Location: citas.php");
    exit();

} else {
    echo "Error: " . $conn->error;
}
?>