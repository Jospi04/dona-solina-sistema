<?php
require_once '../../config/auth.php';
include_once '../../includes/header.php';
?>

<div style="max-width: 600px; margin: 0 auto;">
    <div class="header-actions" style="margin-bottom: 2rem;">
        <a href="index.php" style="color: var(--secondary); text-decoration: none;"><i class="fas fa-arrow-left"></i> Volver al catálogo</a>
        <h2 style="margin-top: 1rem;"><i class="fas fa-plus-circle"></i> Nuevo Producto Regional</h2>
    </div>

    <div class="card" style="text-align: left;">
        <form action="controller.php?action=crear" method="POST">
            <div class="form-group">
                <label>Nombre del Producto</label>
                <input type="text" name="nombre_producto" required placeholder="Ej: Tejas de Ica">
            </div>
            <div class="row" style="display: flex; gap: 1rem;">
                <div class="form-group" style="flex: 1;">
                    <label>Categoría</label>
                    <select name="categoria" style="width: 100%; padding: 0.8rem; border: 2px solid #ecf0f1; border-radius: 8px;">
                        <option value="Dulces">Dulces</option>
                        <option value="Alfajores">Alfajores</option>
                        <option value="Lácteos">Lácteos</option>
                        <option value="Otros">Otros</option>
                    </select>
                </div>
                <div class="form-group" style="flex: 1;">
                    <label>Región de Origen</label>
                    <input type="text" name="region_origen" placeholder="Ej: Ica">
                </div>
            </div>
            <div class="row" style="display: flex; gap: 1rem;">
                <div class="form-group" style="flex: 1;">
                    <label>Precio (S/)</label>
                    <input type="number" step="0.01" name="precio" required>
                </div>
                <div class="form-group" style="flex: 1;">
                    <label>Stock Inicial</label>
                    <input type="number" name="stock" required>
                </div>
            </div>
            <div class="form-group">
                <label>Descripción</label>
                <textarea name="descripcion" rows="4" style="width: 100%; border: 2px solid #ecf0f1; border-radius: 8px; padding: 0.8rem;"></textarea>
            </div>
            <button type="submit" class="btn-manage" style="width: 100%; margin-top: 1rem; background: #f39c12;">Registrar Producto</button>
        </form>
    </div>
</div>

<?php include_once '../../includes/footer.php'; ?>
