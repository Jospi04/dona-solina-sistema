<?php
session_start();

// Si no existe la sesión, redirigir al login
if (!isset($_SESSION['usuario_id'])) {
    header("Location: /index.php");
    exit();
}
?>
