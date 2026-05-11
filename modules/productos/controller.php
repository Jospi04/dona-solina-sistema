<?php
require_once '../../config/auth.php';
require_once '../../config/db.php';

$action = isset($_GET['action']) ? $_GET['action'] : '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $id             = isset($_POST['id']) ? $_POST['id'] : null;
    $nombre         = trim($_POST['nombre_producto']);
    $categoria      = trim($_POST['categoria']);
    $region_origen  = trim($_POST['region_origen']);
    $precio         = $_POST['precio'];
    $stock          = $_POST['stock'];
    $descripcion    = trim($_POST['descripcion']);

    try {
        if ($action === 'crear') {
            $sql = "INSERT INTO producto_regional (nombre_producto, categoria, region_origen, precio, stock, descripcion) VALUES (?, ?, ?, ?, ?, ?)";
            $stmt = $pdo->prepare($sql);
            $stmt->execute([$nombre, $categoria, $region_origen, $precio, $stock, $descripcion]);
            header("Location: index.php?msg=created");
        } 
        elseif ($action === 'editar' && $id) {
            $sql = "UPDATE producto_regional SET nombre_producto=?, categoria=?, region_origen=?, precio=?, stock=?, descripcion=? WHERE id_producto=?";
            $stmt = $pdo->prepare($sql);
            $stmt->execute([$nombre, $categoria, $region_origen, $precio, $stock, $descripcion, $id]);
            header("Location: index.php?msg=updated");
        }
    } catch (PDOException $e) {
        die("Error en la operación de productos: " . $e->getMessage());
    }
}

if ($action === 'eliminar' && isset($_GET['id'])) {
    try {
        $id = $_GET['id'];
        $stmt = $pdo->prepare("DELETE FROM producto_regional WHERE id_producto = ?");
        $stmt->execute([$id]);
        header("Location: index.php?msg=deleted");
    } catch (PDOException $e) {
        die("Error al eliminar producto: " . $e->getMessage());
    }
}
