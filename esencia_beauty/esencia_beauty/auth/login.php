<?php session_start(); ?>
<!DOCTYPE html>
<html>
<head>
    <title>Login</title>
    <link rel="stylesheet" href="../styles.css?v=30">
</head>
<body class="bg-soft">

<div class="top-title">
    🎁 <span>Esencia Beauty</span>
</div>

<div class="form-card">

    <h2>Iniciar sesión</h2>

    <form action="procesar_login.php" method="POST">

        <label>Correo electrónico</label>
        <input type="email" name="correo" required>

        <label>Contraseña</label>
        <input type="password" name="contrasena" placeholder="Contraseña" required>

        <button type="submit">Ingresar</button>

    </form>

    <p style="text-align:center; margin-top:15px;">
        ¿No tienes cuenta?
        <a href="../Formulario/usuarios.php">Regístrate</a>
    </p>

</div>

</body>
</html>