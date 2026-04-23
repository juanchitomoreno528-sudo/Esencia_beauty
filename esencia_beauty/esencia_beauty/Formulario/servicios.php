<?php
include("Conexion/conexion.php");

$servicios = $conn->query("SELECT * FROM servicios");
?>

<div class="cards">

<?php while($s = $servicios->fetch_assoc()) { ?>

    <div class="card">
        <img src="img/<?php 
            if($s['nombre'] == 'Uñas básicas') echo 'unas.jpg';
            elseif($s['nombre'] == 'Uñas acrílicas') echo 'acrilicas.jpg';
            elseif($s['nombre'] == 'Trenzas africanas') echo 'trenzas.jpg';
            elseif($s['nombre'] == 'Corte de cabello') echo 'corte.jpg';
            elseif($s['nombre'] == 'Hidratación capilar') echo 'hidratacion.jpg';
        ?>" class="img-card">

        <h3><?= $s['nombre'] ?></h3>

        <!-- PRECIO DINÁMICO -->
        <p class="precio">$<?= number_format($s['precio'], 0, ',', '.') ?></p>

        <a href="Formulario/citas.php?servicio=<?= urlencode($s['nombre']) ?>" class="btn-card">
            Quiero este servicio
        </a>
    </div>

<?php } ?>

</div>