<?php if(isset($_GET['mensaje'])) { ?>
    <script>
        alert("✅ Cita agendada correctamente 💅");
    </script>
<?php } ?>

<?php
session_start();
include("Conexion/conexion.php");
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Esencia Beauty</title>
    <link rel="stylesheet" href="styles.css?v=600">

    <!-- ICONOS (para WhatsApp PRO) -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
</head>

<body>

<!-- 🔥 BOTÓN WHATSAPP (AHORA SÍ BIEN UBICADO) -->
<a href="https://wa.me/573001234567?text=Hola%20quiero%20agendar%20una%20cita%20en%20Esencia%20Beauty"
   class="whatsapp-btn"
   target="_blank">
   <i class="fab fa-whatsapp"></i>
</a>

<!-- NAVBAR -->
<div class="navbar">

    <div class="logo">
        <img src="img/logo.png" alt="logo">
        <h2>Esencia Beauty</h2>
    </div>

    <div class="menu">
        <a href="index.php">Inicio</a>
        <a href="Formulario/citas.php">Agendar cita</a>
        <a href="Formulario/disponibilidad.php">Disponibilidad</a>

        <?php if(isset($_SESSION['rol']) && $_SESSION['rol'] == 'admin') { ?>
            <a href="admin/admin.php">Admin</a>
        <?php } ?>

        <?php if(isset($_SESSION['id_usuario'])) { ?>
            <a href="auth/logout.php">Salir</a>
        <?php } else { ?>
            <a href="auth/login.php">Login</a>
            <a href="Formulario/usuarios.php">Registro</a>
        <?php } ?>
    </div>

</div>

<!-- BIENVENIDA -->
<section class="bienvenida">
    <h1>✨ Bienvenida a Esencia Beauty 💅</h1>
    <p>Resalta tu belleza con estilo, elegancia y confianza 💖</p>
</section>

<!-- SERVICIOS -->
<section class="servicios">
    <h2>Nuestros Servicios 💅</h2>

    <div class="cards">

    <?php
    $servicios = $conn->query("SELECT * FROM servicios");

    while($s = $servicios->fetch_assoc()) {

        $imagen = "img/default.jpg";

        if($s['nombre'] == 'Uñas básicas') $imagen = 'img/unas.jpg';
        elseif($s['nombre'] == 'Uñas acrílicas') $imagen = 'img/acrilicas.jpg';
        elseif($s['nombre'] == 'Trenzas africanas') $imagen = 'img/trenzas.jpg';
        elseif($s['nombre'] == 'Corte de cabello') $imagen = 'img/corte.jpg';
        elseif($s['nombre'] == 'Hidratación capilar') $imagen = 'img/hidratacion.jpg';
    ?>

        <div class="card">
            <img src="<?php echo $imagen; ?>" class="img-card">

            <h3><?php echo $s['nombre']; ?></h3>

            <p class="precio">
                $<?php echo number_format($s['precio'], 0, ',', '.'); ?>
            </p>

            <a href="Formulario/citas.php?id_servicio=<?php echo $s['id']; ?>" class="btn-card">
                Quiero este servicio
            </a>
        </div>

    <?php } ?>

    </div>
</section>

<!-- GALERÍA -->
<section class="galeria">
    <h2>✨ Nuestros trabajos 💅</h2>

    <div class="galeria-grid">
        <img src="img/galeria1.jpg">
        <img src="img/galeria2.jpg">
        <img src="img/galeria3.jpg">
        <img src="img/unas.jpg">
        <img src="img/acrilicas.jpg">
    </div>
</section>

<!-- QUIÉNES SOMOS -->
<section class="about">
    <h2>Sobre nosotros 💖</h2>
    <p>
        Somos un salón de belleza dedicado a resaltar tu esencia con estilo,
        elegancia y excelencia en cada detalle. Cabello impecable, uñas perfectas
        y una experiencia pensada para consentirte de principio a fin.
    </p>
</section>

</body>
</html>