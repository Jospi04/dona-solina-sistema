<?php
require_once '../../config/auth.php';
require_once '../../config/db.php';

$id = isset($_GET['id']) ? $_GET['id'] : null;
if (!$id) { header("Location: index.php"); exit(); }

$stmt = $pdo->prepare("SELECT * FROM producto_regional WHERE id_producto = ?");
$stmt->execute([$id]);
$producto = $stmt->fetch();

if (!$producto) { header("Location: index.php"); exit(); }

include_once '../../includes/header.php';
?>

<div style="max-width: 600px; margin: 0 auto;">
    <div class="header-actions" style="margin-bottom: 2rem;">
        <a href="index.php" style="color: var(--secondary); text-decoration: none;"><i class="fas fa-arrow-left"></i> Volver al catálogo</a>
        <h2 style="margin-top: 1rem;"><i class="fas fa-edit"></i> Editar Producto</h2>
    </div>

    <div class="card" style="text-align: left;">
        <form action="controller.php?action=editar" method="POST">
            <input type="hidden" name="id" value="<?php echo $producto['id_producto']; ?>">
            <div class="form-group">
                <label>Nombre del Producto</label>
                <input type="text" name="nombre_producto" value="<?php echo $producto['nombre_producto']; ?>" required>
            </div>
            <div class="row" style="display: flex; gap: 1rem;">
                <div class="form-group" style="flex: 1;">
                    <label>Categoría</label>
                    <select name="categoria" style="width: 100%; padding: 0.8rem; border: 2px solid #ecf0f1; border-radius: 8px;">
                        <option value="Dulces" <?php echo ($producto['categoria'] == 'Dulces') ? 'selected' : ''; ?>>Dulces</option>
                        <option value="Alfajores" <?php echo ($producto['categoria'] == 'Alfajores') ? 'selected' : ''; ?>>Alfajores</option>
                        <option value="Lácteos" <?php echo ($producto['categoria'] == 'Lácteos') ? 'selected' : ''; ?>>Lácteos</option>
                        <option value="Otros" <?php echo ($producto['categoria'] == 'Otros') ? 'selected' : ''; ?>>Otros</option>
                    </select>
                </div>
                <div class="form-group" style="flex: 1;">
                    <label>Región de Origen</label>
                    <input type="text" name="region_origen" value="<?php echo $producto['region_origen']; ?>">
                </div>
            </div>
            <div class="row" style="display: flex; gap: 1rem;">
                <div class="form-group" style="flex: 1;">
                    <label>Precio (S/)</label>
                    <input type="number" step="0.01" name="precio" value="<?php echo $producto['precio']; ?>" required>
                </div>
                <div class="form-group" style="flex: 1;">
                    <label>Stock</label>
                    <input type="number" name="stock" value="<?php echo $producto['stock']; ?>" required>
                </div>
            </div>
            <div class="form-group">
                <label>Descripción</label>
                <textarea name="descripcion" rows="4" style="width: 100%; border: 2px solid #ecf0f1; border-radius: 8px; padding: 0.8rem;"><?php echo $producto['descripcion']; ?></textarea>
            </div>
            <button type="submit" class="btn-manage" style="width: 100%; margin-top: 1rem; background: #3498db;">Actualizar Producto</button>
        </form>
    </div>
</div>

<?php include_once '../../includes/footer.php'; ?>
