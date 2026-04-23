<?php
session_start();
include("../Conexion/conexion.php");

if (!isset($_SESSION['id_usuario'])) {
    header("Location: ../auth/login.php");
    exit();
}

$id_usuario = $_SESSION['id_usuario'];
$id_servicio = $_POST['id_servicio'];
$fecha = $_POST['fecha'];
$hora = $_POST['hora'];

// 🔥 UNIR fecha + hora
$fechaCompleta = date("Y-m-d H:i:s", strtotime("$fecha $hora"));

// 🔒 VALIDAR SI YA EXISTE CITA EN ESE BLOQUE
$sql = "SELECT * FROM citas WHERE fecha = ?";
$stmt = $conn->prepare($sql);
$stmt->bind_param("s", $fechaCompleta);
$stmt->execute();
$resultado = $stmt->get_result();

if ($resultado->num_rows > 0) {
    echo "<script>
        alert('❌ Este horario ya está ocupado');
        window.history.back();
    </script>";
    exit();
}

// 💰 PRECIO DEL SERVICIO
$sqlPrecio = "SELECT nombre, precio FROM servicios WHERE id = ?";
$stmtPrecio = $conn->prepare($sqlPrecio);
$stmtPrecio->bind_param("i", $id_servicio);
$stmtPrecio->execute();
$resPrecio = $stmtPrecio->get_result();
$servicio = $resPrecio->fetch_assoc();

$precio = $servicio['precio'];
$nombreServicio = $servicio['nombre'];

// 👤 USUARIO
$nombreUsuario = $_SESSION['nombre'];

// ✅ GUARDAR CITA
$sqlInsert = "INSERT INTO citas (id_usuario, id_servicio, fecha, precio)
VALUES (?, ?, ?, ?)";

$stmtInsert = $conn->prepare($sqlInsert);
$stmtInsert->bind_param("iisi", $id_usuario, $id_servicio, $fechaCompleta, $precio);

if ($stmtInsert->execute()) {

    // 📲 NÚMERO DE LA DUEÑA (CAMBIAR)
    $telefono = "573001234567"; // 👉 TU NÚMERO CON CÓDIGO PAÍS

    // 💬 MENSAJE
    $mensaje = "💅 Nueva cita agendada en Esencia Beauty:%0A";
    $mensaje .= "👤 Cliente: $nombreUsuario%0A";
    $mensaje .= "💇 Servicio: $nombreServicio%0A";
    $mensaje .= "📅 Fecha: $fecha%0A";
    $mensaje .= "⏰ Hora: $hora";

    // 🔗 LINK WHATSAPP
    $url = "https://wa.me/$telefono?text=$mensaje";

    // 🔁 REDIRECCIÓN A WHATSAPP
    header("Location: $url");
    exit();

} else {
    echo "Error al guardar cita";
}
?>