<?php
require_once '../../config/auth.php';
include_once '../../includes/header.php';
?>

<div style="max-width: 600px; margin: 0 auto;">
    <div class="header-actions" style="margin-bottom: 2rem;">
        <a href="index.php" style="color: var(--secondary); text-decoration: none;"><i class="fas fa-arrow-left"></i> Volver al listado</a>
        <h2 style="margin-top: 1rem;"><i class="fas fa-user-plus"></i> Nuevo Cliente</h2>
    </div>

    <div class="card" style="text-align: left;">
        <form action="controller.php?action=crear" method="POST">
            <div class="form-group">
                <label>Nombres</label>
                <input type="text" name="nombre" required>
            </div>
            <div class="form-group">
                <label>Apellidos</label>
                <input type="text" name="apellido" required>
            </div>
            <div class="form-group">
                <label>DNI</label>
                <input type="text" name="dni" required>
            </div>
            <div class="form-group">
                <label>Teléfono</label>
                <input type="text" name="telefono">
            </div>
            <div class="form-group">
                <label>Correo Electrónico</label>
                <input type="email" name="correo">
            </div>
            <div class="form-group">
                <label>Dirección</label>
                <textarea name="direccion" style="width: 100%; border: 2px solid #ecf0f1; border-radius: 8px; padding: 0.8rem;"></textarea>
            </div>
            <button type="submit" class="btn-manage" style="width: 100%; margin-top: 1rem; background: #2ecc71;">Guardar Cliente</button>
        </form>
    </div>
</div>

<?php include_once '../../includes/footer.php'; ?>
