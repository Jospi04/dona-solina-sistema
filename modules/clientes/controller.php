<?php
require_once '../../config/auth.php';
require_once '../../config/db.php';

// Determinar la acción
$action = isset($_GET['action']) ? $_GET['action'] : '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    // Recibir datos del formulario
    $id        = isset($_POST['id']) ? $_POST['id'] : null;
    $nombre    = trim($_POST['nombre']);
    $apellido  = trim($_POST['apellido']);
    $dni       = trim($_POST['dni']);
    $telefono  = trim($_POST['telefono']);
    $direccion = trim($_POST['direccion']);
    $correo    = trim($_POST['correo']);

    try {
        if ($action === 'crear') {
            $sql = "INSERT INTO cliente (nombre, apellido, dni, telefono, direccion, correo) VALUES (?, ?, ?, ?, ?, ?)";
            $stmt = $pdo->prepare($sql);
            $stmt->execute([$nombre, $apellido, $dni, $telefono, $direccion, $correo]);
            header("Location: index.php?msg=created");
        } 
        elseif ($action === 'editar' && $id) {
            $sql = "UPDATE cliente SET nombre=?, apellido=?, dni=?, telefono=?, direccion=?, correo=? WHERE id_cliente=?";
            $stmt = $pdo->prepare($sql);
            $stmt->execute([$nombre, $apellido, $dni, $telefono, $direccion, $correo, $id]);
            header("Location: index.php?msg=updated");
        }
    } catch (PDOException $e) {
        die("Error en la operación: " . $e->getMessage());
    }
}

// Acción de eliminar (vía GET para simplificar)
if ($action === 'eliminar' && isset($_GET['id'])) {
    try {
        $id = $_GET['id'];
        $stmt = $pdo->prepare("DELETE FROM cliente WHERE id_cliente = ?");
        $stmt->execute([$id]);
        header("Location: index.php?msg=deleted");
    } catch (PDOException $e) {
        die("Error al eliminar: " . $e->getMessage());
    }
}
