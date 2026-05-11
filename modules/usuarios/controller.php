<?php
require_once '../../config/auth.php';
require_once '../../config/db.php';

$action = isset($_GET['action']) ? $_GET['action'] : '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $id        = isset($_POST['id']) ? $_POST['id'] : null;
    $usuario   = trim($_POST['nombre_usuario']);
    $correo    = trim($_POST['correo']);
    $password  = trim($_POST['contrasena']);
    $rol       = $_POST['rol'];
    $estado    = $_POST['estado'];

    try {
        if ($action === 'crear') {
            $sql = "INSERT INTO usuario (nombre_usuario, correo, contrasena, rol, estado) VALUES (?, ?, ?, ?, ?)";
            $stmt = $pdo->prepare($sql);
            $stmt->execute([$usuario, $correo, $password, $rol, $estado]);
            header("Location: index.php?msg=created");
        } 
        elseif ($action === 'editar' && $id) {
            // Si la contraseña viene vacía, no la actualizamos
            if (!empty($password)) {
                $sql = "UPDATE usuario SET nombre_usuario=?, correo=?, contrasena=?, rol=?, estado=? WHERE id_usuario=?";
                $stmt = $pdo->prepare($sql);
                $stmt->execute([$usuario, $correo, $password, $rol, $estado, $id]);
            } else {
                $sql = "UPDATE usuario SET nombre_usuario=?, correo=?, rol=?, estado=? WHERE id_usuario=?";
                $stmt = $pdo->prepare($sql);
                $stmt->execute([$usuario, $correo, $rol, $estado, $id]);
            }
            header("Location: index.php?msg=updated");
        }
    } catch (PDOException $e) {
        die("Error en usuarios: " . $e->getMessage());
    }
}

if ($action === 'eliminar' && isset($_GET['id'])) {
    if ($_GET['id'] == 1) die("No puedes eliminar al administrador principal.");
    
    try {
        $id = $_GET['id'];
        $stmt = $pdo->prepare("DELETE FROM usuario WHERE id_usuario = ?");
        $stmt->execute([$id]);
        header("Location: index.php?msg=deleted");
    } catch (PDOException $e) {
        die("Error al eliminar usuario: " . $e->getMessage());
    }
}
