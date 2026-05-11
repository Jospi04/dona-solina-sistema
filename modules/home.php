<?php
require_once '../config/auth.php';
require_once '../config/db.php';
echo '<link rel="stylesheet" href="/assets/css/dashboard.css">';
include_once '../includes/header.php';

// Consultas rápidas para el dashboard (Conteos)
try {
    $totalClientes = $pdo->query("SELECT COUNT(*) FROM cliente")->fetchColumn();
    $totalProductos = $pdo->query("SELECT COUNT(*) FROM producto_regional")->fetchColumn();
    $totalPedidos = $pdo->query("SELECT COUNT(*) FROM pedido")->fetchColumn();
    
    // Sumar el total de ventas
    $ingresosTotales = $pdo->query("SELECT SUM(total) FROM pedido WHERE estado_pedido = 'completado'")->fetchColumn();
    $ingresosTotales = $ingresosTotales ? $ingresosTotales : 0;
} catch (PDOException $e) {
    $totalClientes = $totalProductos = $totalPedidos = 0;
    $ingresosTotales = 0;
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
        <a href="/modules/clientes/index.php" class="btn-manage">Gestionar Clientes</a>
    </div>

    <div class="card">
        <i class="fas fa-box" style="color: #f39c12;"></i>
        <h3>Productos</h3>
        <div class="value"><?php echo $totalProductos; ?></div>
        <a href="/modules/productos/index.php" class="btn-manage">Ver Catálogo</a>
    </div>

    <div class="card">
        <i class="fas fa-shopping-cart" style="color: #2ecc71;"></i>
        <h3>Pedidos</h3>
        <div class="value"><?php echo $totalPedidos; ?></div>
        <a href="/modules/pedidos/index.php" class="btn-manage">Administrar Pedidos</a>
    </div>

    <div class="card">
        <i class="fas fa-money-bill-wave" style="color: #27ae60;"></i>
        <h3>Ingresos Totales</h3>
        <div class="value">S/ <?php echo number_format($ingresosTotales, 2); ?></div>
        <p style="color: #666; font-size: 0.8rem;">Solo pedidos completados</p>
    </div>
</div>

<?php include_once '../includes/footer.php'; ?>
