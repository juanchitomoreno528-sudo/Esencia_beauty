<?php
session_start();
include("../Conexion/conexion.php");

$correo = $_POST['correo'];
$contrasena = $_POST['contrasena'];

/* Buscar usuario */
$sql = "SELECT * FROM usuarios WHERE correo='$correo' AND contrasena='$contrasena'";
$resultado = $conn->query($sql);

if ($resultado->num_rows > 0) {

    $usuario = $resultado->fetch_assoc();

    // 🔥 GUARDAR SESIÓN
    $_SESSION['id_usuario'] = $usuario['id'];
    $_SESSION['nombre'] = $usuario['nombre'];
    $_SESSION['rol'] = $usuario['rol']; // 🔥 ESTA LÍNEA ES CLAVE

    header("Location: ../index.php");
    exit();

} else {
    echo "Correo o contraseña incorrectos";
}
?>