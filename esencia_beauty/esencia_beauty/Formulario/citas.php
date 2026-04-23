<?php
session_start();
include("../Conexion/conexion.php");

// 🔒 PROTEGER
if (!isset($_SESSION['id_usuario'])) {
    header("Location: ../auth/login.php");
    exit();
}

// 🔥 OBTENER SERVICIOS
$servicios = $conn->query("SELECT * FROM servicios");
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Agendar cita</title>
    <link rel="stylesheet" href="../styles.css?v=900">
</head>

<body class="bg-soft">

<div class="form-card">

    <h2>💅 Agendar tu cita</h2>

    <h3 style="text-align:center;">
        Hola, <?= $_SESSION['nombre'] ?> 💖
    </h3>

    <!-- BOTÓN DISPONIBILIDAD -->
    <div style="text-align:center; margin-bottom:15px;">
        <a href="disponibilidad.php" class="btn-disponibilidad">
            📅 Ver disponibilidad
        </a>
    </div>

    <form action="guardar_citas.php" method="POST">

        <!-- SERVICIO -->
        <label>Servicio</label>
        <select name="id_servicio" required>
            <option value="">Selecciona servicio</option>

            <?php while($s = $servicios->fetch_assoc()) { ?>
                <option value="<?= $s['id'] ?>">
                    💅 <?= $s['nombre'] ?> — $<?= number_format($s['precio'], 0, ',', '.') ?>
                </option>
            <?php } ?>
        </select>

        <!-- FECHA -->
        <label>Fecha</label>
        <input type="date" name="fecha" required>

        <!-- HORA -->
        <label>Hora</label>
        <select name="hora" required>
            <option value="">Selecciona hora</option>

            <?php
            $horas = [
                "08:00","08:30",
                "09:00","09:30",
                "10:00","10:30",
                "11:00","11:30",
                "12:00","12:30",
                "13:00","13:30",
                "14:00","14:30",
                "15:00","15:30",
                "16:00","16:30",
                "17:00"
            ];

            foreach ($horas as $h) {
                echo "<option value='$h'>$h</option>";
            }
            ?>
        </select>

        <button type="submit">Confirmar cita</button>

    </form>

    <a href="../index.php" class="link-btn">⬅ Volver al inicio</a>

</div>

</body>
</html>