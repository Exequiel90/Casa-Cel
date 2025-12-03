<?php
// index.php
require_once 'includes/config.php';
require_once 'includes/header.php';

// Obtener estadísticas básicas
try {
    $stmt = $pdo->query("SELECT COUNT(*) as total FROM clientes");
    $totalClientes = $stmt->fetch()['total'];

    $stmt = $pdo->query("SELECT COUNT(*) as total FROM productos");
    $totalProductos = $stmt->fetch()['total'];

    $stmt = $pdo->query("SELECT COUNT(*) as total FROM proveedores");
    $totalProveedores = $stmt->fetch()['total'];
} catch (PDOException $e) {
    $totalClientes = 0;
    $totalProductos = 0;
    $totalProveedores = 0;
}
?>

<div class="row mb-4">
    <div class="col-12">
        <h1 class="display-4">
            <i class="bi bi-house-door"></i> Bienvenido a Casa Cel
        </h1>
        <p class="lead text-muted">Sistema de Gestión Integral</p>
        <hr>
    </div>
</div>

<!-- Tarjetas de estadísticas -->
<div class="row mb-4">
    <div class="col-md-4 mb-3">
        <div class="card border-primary">
            <div class="card-body text-center">
                <i class="bi bi-people fs-1 text-primary"></i>
                <h3 class="mt-3"><?= number_format($totalClientes) ?></h3>
                <p class="text-muted mb-0">Clientes Registrados</p>
            </div>
        </div>
    </div>
    <div class="col-md-4 mb-3">
        <div class="card border-success">
            <div class="card-body text-center">
                <i class="bi bi-box-seam fs-1 text-success"></i>
                <h3 class="mt-3"><?= number_format($totalProductos) ?></h3>
                <p class="text-muted mb-0">Productos en Stock</p>
            </div>
        </div>
    </div>
    <div class="col-md-4 mb-3">
        <div class="card border-info">
            <div class="card-body text-center">
                <i class="bi bi-truck fs-1 text-info"></i>
                <h3 class="mt-3"><?= number_format($totalProveedores) ?></h3>
                <p class="text-muted mb-0">Proveedores Activos</p>
            </div>
        </div>
    </div>
</div>

<!-- BOTÓN DE GALERÍA - AGREGAR AQUÍ -->
<div class="row mb-4">
    <div class="col-12 text-center">
        <div class="card border-0 shadow-lg bg-gradient-primary" style="background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);">
            <div class="card-body py-4 text-white">
                <i class="bi bi-images display-4 mb-3"></i>
                <h2 class="mb-3">Descubre Nuestros Productos</h2>
                <p class="lead mb-4">Explora nuestra amplia gama de celulares y accesorios en una galería visual</p>
                <a href="<?php echo BASE_URL; ?>/galeria.php" class="btn btn-light btn-lg">
                    <i class="bi bi-arrow-right"></i> Ver Galería de Productos
                </a>
            </div>
        </div>
    </div>
</div>

<!-- Módulos principales -->
<div class="row">
    <div class="col-12 mb-4">
        <h3><i class="bi bi-grid"></i> Módulos del Sistema</h3>
    </div>
</div>

<div class="row">
    <!-- Fila 1 - 4 módulos -->
    <div class="col-md-6 col-lg-3 mb-4">
        <div class="card h-100 shadow-sm">
            <div class="card-body">
                <div class="d-flex align-items-center mb-3">
                    <i class="bi bi-people fs-2 text-primary me-3"></i>
                    <h5 class="card-title mb-0">Clientes</h5>
                </div>
                <p class="card-text">Gestión completa de clientes, registro de datos de contacto y seguimiento.</p>
                <a href="<?= BASE_URL ?>/modules/clientes/clientes.php" class="btn btn-primary">
                    <i class="bi bi-arrow-right-circle"></i> Acceder
                </a>
            </div>
        </div>
    </div>

    <div class="col-md-6 col-lg-3 mb-4">
        <div class="card h-100 shadow-sm">
            <div class="card-body">
                <div class="d-flex align-items-center mb-3">
                    <i class="bi bi-box fs-2 text-success me-3"></i>
                    <h5 class="card-title mb-0">Productos</h5>
                </div>
                <p class="card-text">Administración del inventario, precios, categorías y control de stock.</p>
                <a href="<?= BASE_URL ?>/modules/productos/index.php" class="btn btn-success">
                    <i class="bi bi-arrow-right-circle"></i> Acceder
                </a>
            </div>
        </div>
    </div>

    <div class="col-md-6 col-lg-3 mb-4">
        <div class="card h-100 shadow-sm">
            <div class="card-body">
                <div class="d-flex align-items-center mb-3">
                    <i class="bi bi-truck fs-2 text-info me-3"></i>
                    <h5 class="card-title mb-0">Proveedores</h5>
                </div>
                <p class="card-text">Gestión de proveedores, datos fiscales y ubicación geográfica.</p>
                <a href="<?= BASE_URL ?>/modules/proveedores/index.php" class="btn btn-info">
                    <i class="bi bi-arrow-right-circle"></i> Acceder
                </a>
            </div>
        </div>
    </div>

    <div class="col-md-6 col-lg-3 mb-4">
        <div class="card h-100 shadow-sm">
            <div class="card-body">
                <div class="d-flex align-items-center mb-3">
                    <i class="bi bi-cart fs-2 text-warning me-3"></i>
                    <h5 class="card-title mb-0">Ventas</h5>
                </div>
                <p class="card-text">Registro de ventas, facturación y seguimiento de transacciones.</p>
                <a href="<?= BASE_URL ?>/modules/ventas/index.php" class="btn btn-warning">
                    <i class="bi bi-arrow-right-circle"></i> Acceder
                </a>
            </div>
        </div>
    </div>

    <!-- Fila 2 - 3 módulos centrados -->
    <div class="col-md-4 mb-4">
        <div class="card h-100 shadow-sm">
            <div class="card-body">
                <div class="d-flex align-items-center mb-3">
                    <i class="bi bi-bag fs-2 text-danger me-3"></i>
                    <h5 class="card-title mb-0">Compras</h5>
                </div>
                <p class="card-text">Control de compras a proveedores y gestión de inventario entrante.</p>
                <a href="<?= BASE_URL ?>/modules/compras/index.php" class="btn btn-danger">
                    <i class="bi bi-arrow-right-circle"></i> Acceder
                </a>
            </div>
        </div>
    </div>

    <div class="col-md-4 mb-4">
        <div class="card h-100 shadow-sm">
            <div class="card-body">
                <div class="d-flex align-items-center mb-3">
                    <i class="bi bi-images fs-2 text-purple me-3"></i>
                    <h5 class="card-title mb-0">Galería</h5>
                </div>
                <p class="card-text">Explora nuestros productos organizados por categorías en vista visual.</p>
                <a href="<?php echo BASE_URL; ?>/galeria.php" class="btn btn-purple">
                    <i class="bi bi-arrow-right-circle"></i> Ver Galería
                </a>
            </div>
        </div>
    </div>

    <div class="col-md-4 mb-4">
        <div class="card h-100 shadow-sm">
            <div class="card-body">
                <div class="d-flex align-items-center mb-3">
                    <i class="bi bi-graph-up fs-2 text-secondary me-3"></i>
                    <h5 class="card-title mb-0">Reportes</h5>
                </div>
                <p class="card-text">Análisis de ventas, estadísticas y reportes de gestión.</p>
                <a href="#" class="btn btn-secondary disabled">
                    <i class="bi bi-clock"></i> Próximamente
                </a>
            </div>
        </div>
    </div>
    <div class="row mt-4">
        <div class="col-12">
            <div class="alert alert-info">
                <h5><i class="bi bi-info-circle"></i> Información del Sistema</h5>
                <p class="mb-0">Este sistema permite gestionar de manera integral todas las operaciones de Casa Cel. Seleccione un módulo del menú superior o haga clic en las tarjetas para comenzar.</p>
            </div>
        </div>
    </div>


    <?php require_once 'includes/footer.php'; ?>

    <!-- Información adicional -->