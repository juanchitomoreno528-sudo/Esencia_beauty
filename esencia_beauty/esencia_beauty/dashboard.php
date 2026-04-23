<?php
session_start();

if (!isset($_SESSION['usuario'])) {
    header("Location: auth/login.php");
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Dashboard</title>
    <link rel="stylesheet" href="styles.css">
</head>
<body>

<nav>
    <h1>Panel</h1>
    <ul>
        <li><a href="dashboard.php">Inicio</a></li>
        <li><a href="formulario/servicios.php">Servicios</a></li>
        <li><a href="formulario/citas.php">Agendar Cita</a></li>
        <li><a href="auth/logout.php">Salir</a></li>
    </ul>
</nav>

<div class="container">
    <h2>Bienvenido, <?php echo $_SESSION['usuario']; ?></h2>

    <div class="cards">
        <div class="card">
            <h3>Servicios</h3>
            <p>Gestiona los servicios disponibles</p>
            <a href="formulario/servicios.php">Ir</a>
        </div>

        <div class="card">
            <h3>Citas</h3>
            <p>Agenda y administra citas</p>
            <a href="formulario/citas.php">Ir</a>
        </div>
    </div>
</div>

</body>
</html>