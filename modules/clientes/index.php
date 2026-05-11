<?php
require_once '../../config/auth.php';
require_once '../../config/db.php';
include_once '../../includes/header.php';

// Obtener todos los clientes
$stmt = $pdo->query("SELECT * FROM cliente ORDER BY id_cliente DESC");
$clientes = $stmt->fetchAll();

$msg = isset($_GET['msg']) ? $_GET['msg'] : '';
?>

<div class="header-actions" style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 2rem;">
    <h2><i class="fas fa-users"></i> Gestión de Clientes</h2>
    <div style="display: flex; gap: 1rem; align-items: center;">
        <input type="text" class="table-search" placeholder="Buscar cliente..." style="padding: 0.6rem 1rem; border: 2px solid #ecf0f1; border-radius: 25px; outline: none; width: 250px;">
        <a href="crear.php" class="btn-manage" style="background: #2ecc71;"><i class="fas fa-plus"></i> Nuevo Cliente</a>
    </div>
</div>

<?php if ($msg == 'created'): ?>
    <div class="alert alert-success" style="background: #d4edda; color: #155724; padding: 10px; border-radius: 5px; margin-bottom: 1rem;">Cliente registrado con éxito.</div>
<?php elseif ($msg == 'updated'): ?>
    <div class="alert alert-success" style="background: #d1ecf1; color: #0c5460; padding: 10px; border-radius: 5px; margin-bottom: 1rem;">Datos del cliente actualizados.</div>
<?php elseif ($msg == 'deleted'): ?>
    <div class="alert alert-danger" style="background: #f8d7da; color: #721c24; padding: 10px; border-radius: 5px; margin-bottom: 1rem;">Cliente eliminado.</div>
<?php endif; ?>

<div class="card" style="padding: 0; overflow: hidden; text-align: left;">
    <table style="width: 100%; border-collapse: collapse;">
        <thead style="background: var(--secondary); color: white;">
            <tr>
                <th style="padding: 1rem;">Nombre</th>
                <th style="padding: 1rem;">DNI</th>
                <th style="padding: 1rem;">Teléfono</th>
                <th style="padding: 1rem;">Correo</th>
                <th style="padding: 1rem; text-align: center;">Acciones</th>
            </tr>
        </thead>
        <tbody>
            <?php foreach ($clientes as $c): ?>
            <tr style="border-bottom: 1px solid #eee;">
                <td style="padding: 1rem;"><?php echo $c['nombre'] . ' ' . $c['apellido']; ?></td>
                <td style="padding: 1rem;"><?php echo $c['dni']; ?></td>
                <td style="padding: 1rem;"><?php echo $c['telefono']; ?></td>
                <td style="padding: 1rem;"><?php echo $c['correo']; ?></td>
                <td style="padding: 1rem; text-align: center;">
                    <a href="editar.php?id=<?php echo $c['id_cliente']; ?>" style="color: #3498db; margin-right: 10px;"><i class="fas fa-edit"></i></a>
                    <a href="controller.php?action=eliminar&id=<?php echo $c['id_cliente']; ?>" style="color: #e74c3c;" onclick="return confirm('¿Seguro que deseas eliminar este cliente?')"><i class="fas fa-trash"></i></a>
                </td>
            </tr>
            <?php endforeach; ?>
            <?php if (empty($clientes)): ?>
                <tr><td colspan="5" style="padding: 2rem; text-align: center; color: #999;">No hay clientes registrados.</td></tr>
            <?php endif; ?>
        </tbody>
    </table>
</div>

<?php include_once '../../includes/footer.php'; ?>
