<?php
require_once '../../includes/config.php';
requireAuth();
requireAdmin();

if (!isset($_GET['id']) || empty($_GET['id'])) {
    header('Location: index.php');
    exit;
}

$id_compra = intval($_GET['id']);

// Obtener información de la compra
$stmt_compra = $pdo->prepare("
    SELECT c.*, p.nombre as proveedor_nombre 
    FROM compra c 
    LEFT JOIN proveedores p ON c.id_proveedor = p.id_proveedor 
    WHERE c.id_compra = ?
");
$stmt_compra->execute([$id_compra]);
$compra = $stmt_compra->fetch();

if (!$compra) {
    $_SESSION['mensaje'] = "Compra no encontrada";
    $_SESSION['tipo_mensaje'] = 'danger';
    header('Location: index.php');
    exit;
}

// Obtener detalles de la compra
$stmt_detalles = $pdo->prepare("
    SELECT dc.*, pr.nombre as producto_nombre, pr.imagen 
    FROM detalle_compra dc 
    LEFT JOIN productos pr ON dc.id_producto = pr.id_producto 
    WHERE dc.id_compra = ?
");
$stmt_detalles->execute([$id_compra]);
$detalles = $stmt_detalles->fetchAll();
?>

<!DOCTYPE html>
<html lang="es">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Detalle de Compra - Casa Cel</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.0/font/bootstrap-icons.css">
</head>

<body>
    <?php include '../../includes/header.php'; ?>

    <div class="container mt-4">
        <div class="row">
            <div class="col-md-12">
                <div class="card">
                    <div class="card-header d-flex justify-content-between align-items-center">
                        <h4 class="mb-0">Detalle de Compra #<?php echo $compra['id_compra']; ?></h4>
                        <a href="index.php" class="btn btn-secondary btn-sm">
                            <i class="bi bi-arrow-left"></i> Volver
                        </a>
                    </div>
                    <div class="card-body">
                        <!-- Información de la compra -->
                        <div class="row mb-4">
                            <div class="col-md-6">
                                <h6>Información de la Compra</h6>
                                <p><strong>Proveedor:</strong> <?php echo htmlspecialchars($compra['proveedor_nombre']); ?></p>
                                <p><strong>Fecha:</strong> <?php echo date('d/m/Y', strtotime($compra['fecha'])); ?></p>
                            </div>
                            <div class="col-md-6 text-end">
                                <h5 class="text-success">Total: $<?php echo number_format($compra['total'], 2, ',', '.'); ?></h5>
                            </div>
                        </div>

                        <!-- Productos de la compra -->
                        <h6>Productos Comprados</h6>
                        <div class="table-responsive">
                            <table class="table table-striped">
                                <thead>
                                    <tr>
                                        <th>Producto</th>
                                        <th>Cantidad</th>
                                        <th>Precio Unitario</th>
                                        <th>Subtotal</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php foreach ($detalles as $detalle): ?>
                                        <tr>
                                            <td>
                                                <div class="d-flex align-items-center">
                                                    <?php if (!empty($detalle['imagen'])): ?>
                                                        <img src="<?php echo BASE_URL; ?>/uploads/<?php echo $detalle['imagen']; ?>"
                                                            class="rounded me-2" width="40" height="40"
                                                            alt="<?php echo htmlspecialchars($detalle['producto_nombre']); ?>">
                                                    <?php else: ?>
                                                        <div class="bg-light rounded me-2 d-flex align-items-center justify-content-center"
                                                            style="width: 40px; height: 40px;">
                                                            <i class="bi bi-image text-muted"></i>
                                                        </div>
                                                    <?php endif; ?>
                                                    <?php echo htmlspecialchars($detalle['producto_nombre']); ?>
                                                </div>
                                            </td>
                                            <td><?php echo $detalle['cantidad']; ?></td>
                                            <td>$<?php echo number_format($detalle['precio_unitario'], 2, ',', '.'); ?></td>
                                            <td class="fw-bold">
                                                $<?php echo number_format($detalle['cantidad'] * $detalle['precio_unitario'], 2, ',', '.'); ?>
                                            </td>
                                        </tr>
                                    <?php endforeach; ?>
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <?php include '../../includes/footer.php'; ?>
</body>

</html>