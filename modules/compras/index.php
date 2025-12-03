<?php
require_once '../../includes/config.php';
requireAuth();
requireAdmin();

// Obtener compras con información de proveedores
$compras = $pdo->query("
    SELECT c.*, p.nombre as proveedor_nombre 
    FROM compra c 
    LEFT JOIN proveedores p ON c.id_proveedor = p.id_proveedor 
    ORDER BY c.fecha DESC, c.id_compra DESC
")->fetchAll();
?>

<!DOCTYPE html>
<html lang="es">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Compras - Casa Cel</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.0/font/bootstrap-icons.css">
</head>

<body>
    <?php include '../../includes/header.php'; ?>

    <div class="container mt-4">
        <div class="d-flex justify-content-between align-items-center mb-4">
            <h2>Gestión de Compras</h2>
            <a href="nueva.php" class="btn btn-primary">
                <i class="bi bi-plus-circle"></i> Nueva Compra
            </a>
        </div>

        <?php if (empty($compras)): ?>
            <div class="alert alert-info">
                No hay compras registradas. <a href="nueva.php" class="alert-link">Registrar primera compra</a>
            </div>
        <?php else: ?>
            <div class="card">
                <div class="card-header">
                    <h5 class="mb-0">Lista de Compras</h5>
                </div>
                <div class="card-body">
                    <div class="table-responsive">
                        <table class="table table-striped">
                            <thead>
                                <tr>
                                    <th>ID</th>
                                    <th>Proveedor</th>
                                    <th>Fecha</th>
                                    <th>Total</th>
                                    <th>Productos</th>
                                    <th>Acciones</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php foreach ($compras as $compra): ?>
                                    <tr>
                                        <td><?php echo $compra['id_compra']; ?></td>
                                        <td><?php echo htmlspecialchars($compra['proveedor_nombre']); ?></td>
                                        <td><?php echo date('d/m/Y', strtotime($compra['fecha'])); ?></td>
                                        <td class="fw-bold text-success">$<?php echo number_format($compra['total'], 2, ',', '.'); ?></td>
                                        <td>
                                            <span class="badge bg-info">
                                                <?php
                                                $stmt = $pdo->prepare("SELECT COUNT(*) as total FROM detalle_compra WHERE id_compra = ?");
                                                $stmt->execute([$compra['id_compra']]);
                                                $count = $stmt->fetch();
                                                echo $count['total'] . ' producto(s)';
                                                ?>
                                            </span>
                                        </td>
                                        <td>
                                            <a href="detalle.php?id=<?php echo $compra['id_compra']; ?>"
                                                class="btn btn-info btn-sm" title="Ver detalle">
                                                <i class="bi bi-eye"></i>
                                            </a>
                                            <?php if ($auth->esAdmin()): ?>
                                                <a href="eliminar.php?id=<?php echo $compra['id_compra']; ?>"
                                                    class="btn btn-danger btn-sm"
                                                    onclick="return confirm('¿Eliminar esta compra?')" title="Eliminar">
                                                    <i class="bi bi-trash"></i>
                                                </a>
                                            <?php endif; ?>
                                        </td>
                                    </tr>
                                <?php endforeach; ?>
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        <?php endif; ?>
    </div>

    <?php include '../../includes/footer.php'; ?>
</body>

</html>