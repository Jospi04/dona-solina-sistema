<?php
require_once '../../config/auth.php';
require_once '../../config/db.php';
include_once '../../includes/header.php';

// Consulta con JOIN para traer nombres en lugar de IDs
$sql = "SELECT p.*, c.nombre as cliente_nom, c.apellido as cliente_ape, pr.nombre_producto 
        FROM pedido p
        JOIN cliente c ON p.id_cliente = c.id_cliente
        JOIN producto_regional pr ON p.id_producto = pr.id_producto
        ORDER BY p.fecha_pedido DESC";

$stmt = $pdo->query($sql);
$pedidos = $stmt->fetchAll();

$msg = isset($_GET['msg']) ? $_GET['msg'] : '';
?>

<div class="header-actions" style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 2rem;">
    <h2><i class="fas fa-shopping-cart"></i> Gestión de Pedidos</h2>
    <a href="crear.php" class="btn-manage" style="background: #2ecc71;"><i class="fas fa-cart-plus"></i> Nuevo Pedido</a>
</div>

<?php if ($msg == 'created'): ?>
    <div class="alert alert-success" style="background: #d4edda; color: #155724; padding: 10px; border-radius: 5px; margin-bottom: 1rem;">Pedido registrado y stock actualizado.</div>
<?php elseif ($msg == 'deleted'): ?>
    <div class="alert alert-danger" style="background: #f8d7da; color: #721c24; padding: 10px; border-radius: 5px; margin-bottom: 1rem;">Pedido eliminado del historial.</div>
<?php endif; ?>

<div class="card" style="padding: 0; overflow: hidden; text-align: left;">
    <table style="width: 100%; border-collapse: collapse;">
        <thead style="background: var(--secondary); color: white;">
            <tr>
                <th style="padding: 1rem;">Fecha</th>
                <th style="padding: 1rem;">Cliente</th>
                <th style="padding: 1rem;">Producto</th>
                <th style="padding: 1rem;">Cant.</th>
                <th style="padding: 1rem;">Total</th>
                <th style="padding: 1rem;">Estado</th>
                <th style="padding: 1rem; text-align: center;">Acciones</th>
            </tr>
        </thead>
        <tbody>
            <?php foreach ($pedidos as $ped): ?>
            <tr style="border-bottom: 1px solid #eee;">
                <td style="padding: 1rem;"><?php echo date('d/m/Y H:i', strtotime($ped['fecha_pedido'])); ?></td>
                <td style="padding: 1rem;"><?php echo $ped['cliente_nom'] . ' ' . $ped['cliente_ape']; ?></td>
                <td style="padding: 1rem;"><?php echo $ped['nombre_producto']; ?></td>
                <td style="padding: 1rem; text-align: center;"><?php echo $ped['cantidad']; ?></td>
                <td style="padding: 1rem; font-weight: bold; color: #27ae60;">S/ <?php echo number_format($ped['total'], 2); ?></td>
                <td style="padding: 1rem;">
                    <span style="padding: 4px 8px; border-radius: 20px; font-size: 0.8rem; background: <?php 
                        echo ($ped['estado_pedido'] == 'completado') ? '#d4edda' : (($ped['estado_pedido'] == 'pendiente') ? '#fff3cd' : '#f8d7da'); 
                    ?>; color: #333;">
                        <?php echo ucfirst($ped['estado_pedido']); ?>
                    </span>
                </td>
                <td style="padding: 1rem; text-align: center;">
                    <a href="controller.php?action=eliminar&id=<?php echo $ped['id_pedido']; ?>" style="color: #e74c3c;" onclick="return confirm('¿Eliminar este registro de pedido?')"><i class="fas fa-trash"></i></a>
                </td>
            </tr>
            <?php endforeach; ?>
            <?php if (empty($pedidos)): ?>
                <tr><td colspan="7" style="padding: 2rem; text-align: center; color: #999;">No hay pedidos registrados aún.</td></tr>
            <?php endif; ?>
        </tbody>
    </table>
</div>

<?php include_once '../../includes/footer.php'; ?>
