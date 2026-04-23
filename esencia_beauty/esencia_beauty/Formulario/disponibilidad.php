<?php
include("../Conexion/conexion.php");

$fechaSeleccionada = $_GET['fecha'] ?? date("Y-m-d");

// 🔥 HORAS DISPONIBLES
$horas = [
    "08:00","08:30","09:00","09:30",
    "10:00","10:30","11:00","11:30",
    "12:00","12:30","13:00","13:30",
    "14:00","14:30","15:00","15:30",
    "16:00","16:30","17:00"
];

// 🔥 CONSULTAR CITAS DEL DÍA
$sql = "SELECT DATE_FORMAT(fecha, '%H:%i') as hora FROM citas WHERE DATE(fecha) = ?";
$stmt = $conn->prepare($sql);
$stmt->bind_param("s", $fechaSeleccionada);
$stmt->execute();
$result = $stmt->get_result();

$horasOcupadas = [];

while($row = $result->fetch_assoc()){
    $horasOcupadas[] = $row['hora'];
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Disponibilidad</title>
    <link rel="stylesheet" href="../styles.css?v=1000">
</head>

<body class="bg-soft">

<div class="agenda-container">

    <h2 class="titulo-agenda">📅 Disponibilidad</h2>

    <!-- FORMULARIO FECHA -->
    <form method="GET" class="fecha-box">
        <input type="date" name="fecha" value="<?= $fechaSeleccionada ?>">
        <button class="btn-ver">Ver</button>
    </form>

    <!-- HORAS -->
    <div class="grid-horas">

        <?php foreach($horas as $hora): 
            $ocupada = in_array($hora, $horasOcupadas);
        ?>

            <div class="hora <?= $ocupada ? 'ocupada' : 'disponible' ?>">
                <?= $hora ?>
            </div>

        <?php endforeach; ?>

    </div>

</div>

</body>
</html>