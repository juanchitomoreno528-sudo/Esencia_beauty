<!DOCTYPE html>
<html>
<head>
    <title>Registro</title>
    <link rel="stylesheet" href="../styles.css?v=30">
</head>
<body class="bg-soft">

<div class="top-title">
    🎁 <span>Esencia Beauty</span>
</div>

<div class="form-card">

    <h2>Registro de clientes</h2>

   <form action="guardar_usuario.php" method="POST">

    <label>Nombre completo</label>
    <input type="text" name="nombre" required>

    <label>Correo electrónico</label>
    <input type="email" name="correo" required>

    <!-- NUEVO CAMPO -->
    <label>Teléfono</label>
    <input type="text" name="telefono" placeholder="Ej: 3001234567" required>

    <label>Contraseña</label>
    <input type="password" name="contrasena" required>

    <button type="submit">Registrar cliente</button>

</form>

</div>

</body>
</html>