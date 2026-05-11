<?php
session_start();
require_once '../config/db.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $usuario = trim($_POST['usuario']);
    $password = trim($_POST['password']);

    if (empty($usuario) || empty($password)) {
        header("Location: ../index.php?error=empty");
        exit();
    }

    try {
        // Consulta para buscar el usuario
        $stmt = $pdo->prepare("SELECT * FROM usuario WHERE nombre_usuario = ? AND estado = 'activo' LIMIT 1");
        $stmt->execute([$usuario]);
        $user = $stmt->fetch();

        // En este caso, comparamos texto plano según database.sql
        // IMPORTANTE: En producción usar password_hash() y password_verify()
        if ($user && $password === $user['contrasena']) {
            // Login exitoso: Guardar datos en sesión
            $_SESSION['usuario_id'] = $user['id_usuario'];
            $_SESSION['usuario_nombre'] = $user['nombre_usuario'];
            $_SESSION['usuario_rol'] = $user['rol'];

            header("Location: ../modules/home.php");
            exit();
        } else {
            // Datos incorrectos
            header("Location: ../index.php?error=invalid");
            exit();
        }

    } catch (PDOException $e) {
        die("Error en el sistema: " . $e->getMessage());
    }
} else {
    header("Location: ../index.php");
    exit();
}
