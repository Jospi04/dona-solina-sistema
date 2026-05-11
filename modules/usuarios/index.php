<?php
require_once '../../config/auth.php';
require_once '../../config/db.php';
include_once '../../includes/header.php';

$stmt = $pdo->query("SELECT * FROM usuario ORDER BY id_usuario ASC");
$usuarios = $stmt->fetchAll();

$msg = isset($_GET['msg']) ? $_GET['msg'] : '';
?>

<div class="header-actions" style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 2rem;">
    <h2><i class="fas fa-user-shield"></i> Control de Usuarios</h2>
    <a href="crear.php" class="btn-manage" style="background: #9b59b6;"><i class="fas fa-user-plus"></i> Nuevo Admin/User</a>
</div>

<div class="card" style="padding: 0; overflow: hidden; text-align: left;">
    <table style="width: 100%; border-collapse: collapse;">
        <thead style="background: var(--secondary); color: white;">
            <tr>
                <th style="padding: 1rem;">ID</th>
                <th style="padding: 1rem;">Usuario</th>
                <th style="padding: 1rem;">Correo</th>
                <th style="padding: 1rem;">Rol</th>
                <th style="padding: 1rem;">Estado</th>
                <th style="padding: 1rem; text-align: center;">Acciones</th>
            </tr>
        </thead>
        <tbody>
            <?php foreach ($usuarios as $u): ?>
            <tr style="border-bottom: 1px solid #eee;">
                <td style="padding: 1rem;"><?php echo $u['id_usuario']; ?></td>
                <td style="padding: 1rem;"><strong><?php echo $u['nombre_usuario']; ?></strong></td>
                <td style="padding: 1rem;"><?php echo $u['correo']; ?></td>
                <td style="padding: 1rem;"><span style="text-transform: capitalize;"><?php echo $u['rol']; ?></span></td>
                <td style="padding: 1rem;">
                    <span style="color: <?php echo ($u['estado'] == 'activo') ? '#27ae60' : '#e74c3c'; ?>;">
                        ● <?php echo ucfirst($u['estado']); ?>
                    </span>
                </td>
                <td style="padding: 1rem; text-align: center;">
                    <a href="editar.php?id=<?php echo $u['id_usuario']; ?>" style="color: #3498db; margin-right: 10px;"><i class="fas fa-edit"></i></a>
                    <?php if ($u['id_usuario'] != 1): ?>
                        <a href="controller.php?action=eliminar&id=<?php echo $u['id_usuario']; ?>" style="color: #e74c3c;" onclick="return confirm('¿Eliminar acceso a este usuario?')"><i class="fas fa-trash"></i></a>
                    <?php endif; ?>
                </td>
            </tr>
            <?php endforeach; ?>
        </tbody>
    </table>
</div>

<?php include_once '../../includes/footer.php'; ?>
