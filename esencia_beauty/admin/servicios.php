<?php
session_start();
include("../Conexion/conexion.php");

// 🔒 SOLO ADMIN
if(!isset($_SESSION['rol']) || $_SESSION['rol'] != 'admin'){
    header("Location: ../index.php");
    exit();
}

// ELIMINAR
if(isset($_GET['eliminar'])){
    $id = $_GET['eliminar'];
    $conn->query("DELETE FROM servicios WHERE id = $id");
    header("Location: servicios.php");
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Servicios</title>
    <link rel="stylesheet" href="../styles.css?v=3">
</head>
<body>

<div class="navbar">
    <h2>💅 Servicios</h2>
    <a href="admin.php">Volver</a>
</div>

<!-- ✅ FORMULARIO -->
<div class="contenedor">
    <div class="card">
        <div class="info">
            <h3>Agregar servicio</h3>

            <form method="POST" action="../Formulario/guardar_servicio.php">
                <input type="text" name="nombre" placeholder="Nombre" required>
                <input type="number" name="precio" placeholder="Precio" required>

                <button class="btn" type="submit">Guardar</button>
            </form>
        </div>
    </div>
</div>

<!-- ✅ LISTA BONITA -->
<div class="contenedor">

<?php
$servicios = $conn->query("SELECT * FROM servicios");

while($s = $servicios->fetch_assoc()){
?>

<div class="card">
    <div class="info">
        <h3><?= $s['nombre'] ?></h3>
        <p class="precio">$<?= number_format($s['precio'],0,',','.') ?></p>

        <a href="?eliminar=<?= $s['id'] ?>" class="btn">Eliminar</a>
    </div>
</div>

<?php } ?>

</div>

</body>
</html>