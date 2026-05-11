<?php
require_once '../../config/auth.php';
require_once '../../config/db.php';

$action = isset($_GET['action']) ? $_GET['action'] : '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $id_cliente    = $_POST['id_cliente'];
    $id_producto   = $_POST['id_producto'];
    $cantidad      = $_POST['cantidad'];
    $estado_pedido = $_POST['estado_pedido'];

    try {
        // 1. Obtener el precio del producto para calcular el total
        $stmt_p = $pdo->prepare("SELECT precio, stock FROM producto_regional WHERE id_producto = ?");
        $stmt_p->execute([$id_producto]);
        $prod = $stmt_p->fetch();

        if (!$prod) die("Producto no encontrado.");
        if ($prod['stock'] < $cantidad) die("No hay suficiente stock disponible.");

        $total = $prod['precio'] * $cantidad;

        if ($action === 'crear') {
            // 2. Insertar el pedido
            $sql = "INSERT INTO pedido (id_cliente, id_producto, cantidad, total, estado_pedido) VALUES (?, ?, ?, ?, ?)";
            $stmt = $pdo->prepare($sql);
            $stmt->execute([$id_cliente, $id_producto, $cantidad, $total, $estado_pedido]);

            // 3. Restar del stock si el pedido se completa o queda pendiente
            if ($estado_pedido !== 'cancelado') {
                $pdo->prepare("UPDATE producto_regional SET stock = stock - ? WHERE id_producto = ?")->execute([$cantidad, $id_producto]);
            }

            header("Location: index.php?msg=created");
        }
    } catch (PDOException $e) {
        die("Error en pedidos: " . $e->getMessage());
    }
}

if ($action === 'eliminar' && isset($_GET['id'])) {
    try {
        $id = $_GET['id'];
        $stmt = $pdo->prepare("DELETE FROM pedido WHERE id_pedido = ?");
        $stmt->execute([$id]);
        header("Location: index.php?msg=deleted");
    } catch (PDOException $e) {
        die("Error al eliminar pedido: " . $e->getMessage());
    }
}
