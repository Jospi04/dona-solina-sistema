<?php
require_once '../../config/auth.php';
require_once '../../config/db.php';

// Obtener datos para los select
$clientes = $pdo->query("SELECT id_cliente, nombre, apellido FROM cliente ORDER BY nombre ASC")->fetchAll();
$productos = $pdo->query("SELECT id_producto, nombre_producto, precio, stock FROM producto_regional WHERE stock > 0 ORDER BY nombre_producto ASC")->fetchAll();

include_once '../../includes/header.php';
?>

<div style="max-width: 600px; margin: 0 auto;">
    <div class="header-actions" style="margin-bottom: 2rem;">
        <a href="index.php" style="color: var(--secondary); text-decoration: none;"><i class="fas fa-arrow-left"></i> Volver a pedidos</a>
        <h2 style="margin-top: 1rem;"><i class="fas fa-cart-plus"></i> Registrar Nuevo Pedido</h2>
    </div>

    <div class="card" style="text-align: left;">
        <form action="controller.php?action=crear" method="POST">
            
            <div class="form-group">
                <label>Seleccionar Cliente</label>
                <select name="id_cliente" required style="width: 100%; padding: 0.8rem; border: 2px solid #ecf0f1; border-radius: 8px;">
                    <option value="">-- Seleccione un cliente --</option>
                    <?php foreach ($clientes as $c): ?>
                        <option value="<?php echo $c['id_cliente']; ?>"><?php echo $c['nombre'] . ' ' . $c['apellido']; ?></option>
                    <?php endforeach; ?>
                </select>
            </div>

            <div class="form-group">
                <label>Seleccionar Producto</label>
                <select name="id_producto" required style="width: 100%; padding: 0.8rem; border: 2px solid #ecf0f1; border-radius: 8px;">
                    <option value="">-- Seleccione un dulce --</option>
                    <?php foreach ($productos as $p): ?>
                        <option value="<?php echo $p['id_producto']; ?>">
                            <?php echo $p['nombre_producto']; ?> (Precio: S/ <?php echo $p['precio']; ?> - Stock: <?php echo $p['stock']; ?>)
                        </option>
                    <?php endforeach; ?>
                </select>
            </div>

            <div class="row" style="display: flex; gap: 1rem;">
                <div class="form-group" style="flex: 1;">
                    <label>Cantidad</label>
                    <input type="number" name="cantidad" value="1" min="1" required>
                </div>
                <div class="form-group" style="flex: 1;">
                    <label>Estado del Pedido</label>
                    <select name="estado_pedido" style="width: 100%; padding: 0.8rem; border: 2px solid #ecf0f1; border-radius: 8px;">
                        <option value="pendiente">Pendiente</option>
                        <option value="completado">Completado</option>
                    </select>
                </div>
            </div>

            <div style="background: #f8f9fa; padding: 1rem; border-radius: 8px; margin-top: 1rem; border: 1px dashed #ccc; text-align: center;">
                <small style="color: #666;">El total se calculará automáticamente al guardar.</small>
            </div>

            <button type="submit" class="btn-manage" style="width: 100%; margin-top: 1.5rem; background: #2ecc71;">Finalizar Pedido</button>
        </form>
    </div>
</div>

<?php include_once '../../includes/footer.php'; ?>
