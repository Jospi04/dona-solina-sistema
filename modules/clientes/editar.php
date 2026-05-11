<?php
require_once '../../config/auth.php';
require_once '../../config/db.php';

$id = isset($_GET['id']) ? $_GET['id'] : null;
if (!$id) { header("Location: index.php"); exit(); }

$stmt = $pdo->prepare("SELECT * FROM cliente WHERE id_cliente = ?");
$stmt->execute([$id]);
$cliente = $stmt->fetch();

if (!$cliente) { header("Location: index.php"); exit(); }

include_once '../../includes/header.php';
?>

<div style="max-width: 600px; margin: 0 auto;">
    <div class="header-actions" style="margin-bottom: 2rem;">
        <a href="index.php" style="color: var(--secondary); text-decoration: none;"><i class="fas fa-arrow-left"></i> Volver al listado</a>
        <h2 style="margin-top: 1rem;"><i class="fas fa-user-edit"></i> Editar Cliente</h2>
    </div>

    <div class="card" style="text-align: left;">
        <form action="controller.php?action=editar" method="POST">
            <input type="hidden" name="id" value="<?php echo $cliente['id_cliente']; ?>">
            <div class="form-group">
                <label>Nombres</label>
                <input type="text" name="nombre" value="<?php echo $cliente['nombre']; ?>" required>
            </div>
            <div class="form-group">
                <label>Apellidos</label>
                <input type="text" name="apellido" value="<?php echo $cliente['apellido']; ?>" required>
            </div>
            <div class="form-group">
                <label>DNI</label>
                <input type="text" name="dni" value="<?php echo $cliente['dni']; ?>" required>
            </div>
            <div class="form-group">
                <label>Teléfono</label>
                <input type="text" name="telefono" value="<?php echo $cliente['telefono']; ?>">
            </div>
            <div class="form-group">
                <label>Correo Electrónico</label>
                <input type="email" name="correo" value="<?php echo $cliente['correo']; ?>">
            </div>
            <div class="form-group">
                <label>Dirección</label>
                <textarea name="direccion" style="width: 100%; border: 2px solid #ecf0f1; border-radius: 8px; padding: 0.8rem;"><?php echo $cliente['direccion']; ?></textarea>
            </div>
            <button type="submit" class="btn-manage" style="width: 100%; margin-top: 1rem;">Actualizar Datos</button>
        </form>
    </div>
</div>

<?php include_once '../../includes/footer.php'; ?>
