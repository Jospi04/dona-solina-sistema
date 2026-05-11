<?php
require_once '../../config/auth.php';
require_once '../../config/db.php';
include_once '../../includes/header.php';

$stmt = $pdo->query("SELECT * FROM producto_regional ORDER BY id_producto DESC");
$productos = $stmt->fetchAll();

$msg = isset($_GET['msg']) ? $_GET['msg'] : '';
?>

<div class="header-actions" style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 2rem;">
    <h2><i class="fas fa-box"></i> Catálogo de Productos</h2>
    <a href="crear.php" class="btn-manage" style="background: #f39c12;"><i class="fas fa-plus"></i> Nuevo Producto</a>
</div>

<?php if ($msg == 'created'): ?>
    <div class="alert alert-success" style="background: #fff3cd; color: #856404; padding: 10px; border-radius: 5px; margin-bottom: 1rem;">Producto agregado al inventario.</div>
<?php elseif ($msg == 'updated'): ?>
    <div class="alert alert-success" style="background: #d1ecf1; color: #0c5460; padding: 10px; border-radius: 5px; margin-bottom: 1rem;">Producto actualizado correctamente.</div>
<?php elseif ($msg == 'deleted'): ?>
    <div class="alert alert-danger" style="background: #f8d7da; color: #721c24; padding: 10px; border-radius: 5px; margin-bottom: 1rem;">Producto eliminado del catálogo.</div>
<?php endif; ?>

<div class="card" style="padding: 0; overflow: hidden; text-align: left;">
    <table style="width: 100%; border-collapse: collapse;">
        <thead style="background: var(--secondary); color: white;">
            <tr>
                <th style="padding: 1rem;">Producto</th>
                <th style="padding: 1rem;">Categoría</th>
                <th style="padding: 1rem;">Origen</th>
                <th style="padding: 1rem;">Precio</th>
                <th style="padding: 1rem;">Stock</th>
                <th style="padding: 1rem; text-align: center;">Acciones</th>
            </tr>
        </thead>
        <tbody>
            <?php foreach ($productos as $p): ?>
            <tr style="border-bottom: 1px solid #eee;">
                <td style="padding: 1rem;">
                    <strong><?php echo $p['nombre_producto']; ?></strong><br>
                    <small style="color: #666;"><?php echo substr($p['descripcion'], 0, 50) . '...'; ?></small>
                </td>
                <td style="padding: 1rem;"><?php echo $p['categoria']; ?></td>
                <td style="padding: 1rem;"><?php echo $p['region_origen']; ?></td>
                <td style="padding: 1rem;">S/ <?php echo number_format($p['precio'], 2); ?></td>
                <td style="padding: 1rem;">
                    <span style="background: <?php echo ($p['stock'] < 10) ? '#fadbd8' : '#d4edda'; ?>; padding: 4px 8px; border-radius: 4px; font-weight: bold;">
                        <?php echo $p['stock']; ?>
                    </span>
                </td>
                <td style="padding: 1rem; text-align: center;">
                    <a href="editar.php?id=<?php echo $p['id_producto']; ?>" style="color: #3498db; margin-right: 10px;"><i class="fas fa-edit"></i></a>
                    <a href="controller.php?action=eliminar&id=<?php echo $p['id_producto']; ?>" style="color: #e74c3c;" onclick="return confirm('¿Eliminar este producto del sistema?')"><i class="fas fa-trash"></i></a>
                </td>
            </tr>
            <?php endforeach; ?>
        </tbody>
    </table>
</div>

<?php include_once '../../includes/footer.php'; ?>
