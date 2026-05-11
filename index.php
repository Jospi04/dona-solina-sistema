<?php
session_start();

// Si ya está logueado, redirigir al home
if (isset($_SESSION['usuario_id'])) {
    header("Location: modules/home.php");
    exit();
}

$error = isset($_GET['error']) ? $_GET['error'] : '';
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login - Doña Solina</title>
    <link rel="icon" href="assets/img/logo.png" type="image/png">
    <link rel="stylesheet" href="assets/css/global.css">
    <link rel="stylesheet" href="assets/css/login.css">
    <!-- Google Fonts -->
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;600;700&display=swap" rel="stylesheet">
</head>
<body class="login-page">

    <div class="login-container">
        <div class="logo">
            <img src="assets/img/logo.png" alt="Doña Solina Logo" style="width: 80px; margin-bottom: 10px;">
            <h1 style="color: #f39c12; margin-bottom: 10px; font-size: 1.8rem;">Doña Solina</h1>
        </div>
        <h2>Bienvenido</h2>
        <p>Ingresa tus credenciales para continuar</p>

        <?php if ($error == 'invalid'): ?>
            <div class="alert alert-danger">
                Usuario o contraseña incorrectos.
            </div>
        <?php endif; ?>

        <form action="includes/auth_controller.php" method="POST">
            <div class="form-group">
                <label for="usuario">Usuario</label>
                <input type="text" id="usuario" name="usuario" placeholder="Ej: admin" required>
            </div>
            <div class="form-group">
                <label for="password">Contraseña</label>
                <input type="password" id="password" name="password" placeholder="••••••••" required>
            </div>
            <button type="submit" class="btn-login">Iniciar Sesión</button>
        </form>
    </div>

    <script src="assets/js/main.js"></script>
</body>
</html>
