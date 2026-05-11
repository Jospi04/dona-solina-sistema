<?php
require_once '../config/auth.php';
require_once '../config/db.php';
include_once '../includes/header.php';

// Consultas rápidas para el dashboard (Conteos)
try {
    $totalClientes = $pdo->query("SELECT COUNT(*) FROM cliente")->fetchColumn();
    $totalProductos = $pdo->query("SELECT COUNT(*) FROM producto_regional")->fetchColumn();
    $totalPedidos = $pdo->query("SELECT COUNT(*) FROM pedido")->fetchColumn();
} catch (PDOException $e) {
    $totalClientes = $totalProductos = $totalPedidos = 0;
}
?>

<div class="welcome-section">
    <h1>Bienvenido, <?php echo $_SESSION['usuario_nombre']; ?>!</h1>
    <p>Panel de administración de "Dulces Regionales: Doña Solina".</p>
</div>

<div class="dashboard-grid">
    <div class="card">
        <i class="fas fa-users fa-3x" style="color: #3498db; margin-bottom: 1rem;"></i>
        <h3>Clientes</h3>
        <div class="value"><?php echo $totalClientes; ?></div>
        <a href="/modules/clientes/index.php" class="btn-link">Gestionar Clientes</a>
    </div>

    <div class="card">
        <i class="fas fa-box fa-3x" style="color: #f39c12; margin-bottom: 1rem;"></i>
        <h3>Productos</h3>
        <div class="value"><?php echo $totalProductos; ?></div>
        <a href="/modules/productos/index.php" class="btn-link">Ver Catálogo</a>
    </div>

    <div class="card">
        <i class="fas fa-shopping-cart fa-3x" style="color: #2ecc71; margin-bottom: 1rem;"></i>
        <h3>Pedidos</h3>
        <div class="value"><?php echo $totalPedidos; ?></div>
        <a href="/modules/pedidos/index.php" class="btn-link">Administrar Pedidos</a>
    </div>
</div>

<?php include_once '../includes/footer.php'; ?>
