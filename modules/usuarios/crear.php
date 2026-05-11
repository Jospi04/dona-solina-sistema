<?php
require_once '../../config/auth.php';
include_once '../../includes/header.php';
?>

<div style="max-width: 600px; margin: 0 auto;">
    <div class="header-actions" style="margin-bottom: 2rem;">
        <a href="index.php" style="color: var(--secondary); text-decoration: none;"><i class="fas fa-arrow-left"></i> Volver a usuarios</a>
        <h2 style="margin-top: 1rem;"><i class="fas fa-user-plus"></i> Crear Nuevo Acceso</h2>
    </div>

    <div class="card" style="text-align: left;">
        <form action="controller.php?action=crear" method="POST">
            <div class="form-group">
                <label>Nombre de Usuario</label>
                <input type="text" name="nombre_usuario" required>
            </div>
            <div class="form-group">
                <label>Correo Electrónico</label>
                <input type="email" name="correo" required>
            </div>
            <div class="form-group">
                <label>Contraseña</label>
                <input type="password" name="contrasena" required>
            </div>
            <div class="row" style="display: flex; gap: 1rem;">
                <div class="form-group" style="flex: 1;">
                    <label>Rol</label>
                    <select name="rol" style="width: 100%; padding: 0.8rem; border: 2px solid #ecf0f1; border-radius: 8px;">
                        <option value="empleado">Empleado</option>
                        <option value="administrador">Administrador</option>
                    </select>
                </div>
                <div class="form-group" style="flex: 1;">
                    <label>Estado</label>
                    <select name="estado" style="width: 100%; padding: 0.8rem; border: 2px solid #ecf0f1; border-radius: 8px;">
                        <option value="activo">Activo</option>
                        <option value="inactivo">Inactivo</option>
                    </select>
                </div>
            </div>
            <button type="submit" class="btn-manage" style="width: 100%; margin-top: 1.5rem; background: #9b59b6;">Crear Usuario</button>
        </form>
    </div>
</div>

<?php include_once '../../includes/footer.php'; ?>
