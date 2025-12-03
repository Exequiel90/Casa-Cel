<?php
require_once '../../includes/config.php';
requireAuth();
requireAdmin();

$error = '';
$success = '';

// Obtener proveedores y productos para los dropdowns
$proveedores = $pdo->query("SELECT * FROM proveedores ORDER BY nombre")->fetchAll();
$productos = $pdo->query("SELECT * FROM productos WHERE activo = 1 ORDER BY nombre")->fetchAll();

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    try {
        $id_proveedor = intval($_POST['id_proveedor'] ?? 0);
        $fecha = $_POST['fecha'] ?? date('Y-m-d');
        $productos_compra = $_POST['productos'] ?? [];
        $cantidades = $_POST['cantidades'] ?? [];
        $precios_unitarios = $_POST['precios_unitarios'] ?? [];

        // Validaciones
        if ($id_proveedor <= 0) {
            throw new Exception("Debe seleccionar un proveedor");
        }

        if (empty($productos_compra) || count(array_filter($productos_compra)) == 0) {
            throw new Exception("Debe agregar al menos un producto a la compra");
        }

        $pdo->beginTransaction();

        // 1. Insertar la compra
        $stmt_compra = $pdo->prepare("
            INSERT INTO compra (id_proveedor, fecha, total) 
            VALUES (?, ?, 0)
        ");
        $stmt_compra->execute([$id_proveedor, $fecha]);
        $id_compra = $pdo->lastInsertId();

        $total_compra = 0;

        // 2. Insertar detalles de compra y actualizar stock
        foreach ($productos_compra as $index => $id_producto) {
            if (empty($id_producto)) continue;

            $cantidad = intval($cantidades[$index] ?? 0);
            $precio_unitario = floatval($precios_unitarios[$index] ?? 0);

            if ($cantidad <= 0 || $precio_unitario <= 0) {
                throw new Exception("Cantidad y precio unitario deben ser mayores a 0");
            }

            $subtotal = $cantidad * $precio_unitario;
            $total_compra += $subtotal;

            // Insertar detalle de compra
            $stmt_detalle = $pdo->prepare("
                INSERT INTO detalle_compra (id_compra, id_producto, cantidad, precio_unitario) 
                VALUES (?, ?, ?, ?)
            ");
            $stmt_detalle->execute([$id_compra, $id_producto, $cantidad, $precio_unitario]);

            // Actualizar stock del producto
            $stmt_update_stock = $pdo->prepare("
                UPDATE productos 
                SET stock = stock + ? 
                WHERE id_producto = ?
            ");
            $stmt_update_stock->execute([$cantidad, $id_producto]);
        }

        // 3. Actualizar el total de la compra
        $stmt_update_total = $pdo->prepare("UPDATE compra SET total = ? WHERE id_compra = ?");
        $stmt_update_total->execute([$total_compra, $id_compra]);

        $pdo->commit();

        $_SESSION['mensaje'] = "Compra registrada correctamente. Total: $" . number_format($total_compra, 2);
        $_SESSION['tipo_mensaje'] = 'success';
        header('Location: index.php');
        exit;
    } catch (Exception $e) {
        $pdo->rollBack();
        $error = $e->getMessage();
    }
}
?>

<!DOCTYPE html>
<html lang="es">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Nueva Compra - Casa Cel</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.0/font/bootstrap-icons.css">
    <style>
        .product-row {
            border-bottom: 1px solid #dee2e6;
            padding: 10px 0;
        }

        .product-row:last-child {
            border-bottom: none;
        }

        .subtotal {
            font-weight: bold;
            color: #198754;
        }

        #totalCompra {
            font-size: 1.5rem;
            font-weight: bold;
        }
    </style>
</head>

<body>
    <?php include '../../includes/header.php'; ?>

    <div class="container mt-4">
        <div class="row">
            <div class="col-md-12">
                <div class="card">
                    <div class="card-header d-flex justify-content-between align-items-center">
                        <h4 class="mb-0">Registrar Nueva Compra</h4>
                        <a href="index.php" class="btn btn-secondary btn-sm">
                            <i class="bi bi-arrow-left"></i> Volver a Compras
                        </a>
                    </div>
                    <div class="card-body">
                        <?php if ($error): ?>
                            <div class="alert alert-danger"><?php echo $error; ?></div>
                        <?php endif; ?>

                        <form method="POST" id="formCompra">
                            <!-- Información de la compra -->
                            <div class="row mb-4">
                                <div class="col-md-6">
                                    <label for="id_proveedor" class="form-label">Proveedor *</label>
                                    <select class="form-select" id="id_proveedor" name="id_proveedor" required>
                                        <option value="">Seleccionar proveedor</option>
                                        <?php foreach ($proveedores as $proveedor): ?>
                                            <option value="<?php echo $proveedor['id_proveedor']; ?>"
                                                <?php echo (($_POST['id_proveedor'] ?? '') == $proveedor['id_proveedor']) ? 'selected' : ''; ?>>
                                                <?php echo htmlspecialchars($proveedor['nombre']); ?>
                                            </option>
                                        <?php endforeach; ?>
                                    </select>
                                </div>
                                <div class="col-md-6">
                                    <label for="fecha" class="form-label">Fecha de Compra</label>
                                    <input type="date" class="form-control" id="fecha" name="fecha"
                                        value="<?php echo $_POST['fecha'] ?? date('Y-m-d'); ?>" required>
                                </div>
                            </div>

                            <!-- Productos de la compra -->
                            <h5 class="mb-3">Productos de la Compra</h5>
                            <div id="productosContainer">
                                <!-- Fila de producto se agregará aquí dinámicamente -->
                                <div class="product-row row align-items-center mb-3">
                                    <div class="col-md-5">
                                        <select class="form-select producto-select" name="productos[]" required>
                                            <option value="">Seleccionar producto</option>
                                            <?php foreach ($productos as $producto): ?>
                                                <option value="<?php echo $producto['id_producto']; ?>"
                                                    data-precio="<?php echo $producto['precio']; ?>">
                                                    <?php echo htmlspecialchars($producto['nombre']); ?>
                                                    (Stock: <?php echo $producto['stock']; ?>)
                                                </option>
                                            <?php endforeach; ?>
                                        </select>
                                    </div>
                                    <div class="col-md-2">
                                        <input type="number" class="form-control cantidad" name="cantidades[]"
                                            placeholder="Cantidad" min="1" required>
                                    </div>
                                    <div class="col-md-3">
                                        <input type="number" class="form-control precio" name="precios_unitarios[]"
                                            step="0.01" min="0.01" placeholder="Precio unitario" required>
                                    </div>
                                    <div class="col-md-1">
                                        <span class="subtotal">$0.00</span>
                                    </div>
                                    <div class="col-md-1">
                                        <button type="button" class="btn btn-danger btn-sm remove-product" disabled>
                                            <i class="bi bi-trash"></i>
                                        </button>
                                    </div>
                                </div>
                            </div>

                            <!-- Botón para agregar más productos -->
                            <div class="row mb-4">
                                <div class="col-12">
                                    <button type="button" id="agregarProducto" class="btn btn-outline-primary">
                                        <i class="bi bi-plus-circle"></i> Agregar Otro Producto
                                    </button>
                                </div>
                            </div>
                            <div class="alert alert-info">
                                <strong>¿No encuentras el producto?</strong>
                                Primero debes agregarlo en el módulo de Productos.
                                <a href="../productos/index.php" class="alert-link" target="_blank">
                                    <i class="bi bi-box-arrow-up-right"></i> Ir a Gestión de Productos
                                </a>
                            </div>

                            <!-- Total de la compra -->
                            <div class="row">
                                <div class="col-md-8"></div>
                                <div class="col-md-4">
                                    <div class="card bg-light">
                                        <div class="card-body">
                                            <div class="d-flex justify-content-between align-items-center">
                                                <strong>Total de la Compra:</strong>
                                                <span id="totalCompra" class="text-success">$0.00</span>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>

                            <!-- Botones de acción -->
                            <div class="row mt-4">
                                <div class="col-12">
                                    <div class="d-grid gap-2 d-md-flex justify-content-md-end">
                                        <button type="reset" class="btn btn-secondary">Cancelar</button>
                                        <button type="submit" class="btn btn-primary">Registrar Compra</button>
                                    </div>
                                </div>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <?php include '../../includes/footer.php'; ?>

    <script>
        document.addEventListener('DOMContentLoaded', function() {
            const productosContainer = document.getElementById('productosContainer');
            const agregarProductoBtn = document.getElementById('agregarProducto');
            const totalCompraSpan = document.getElementById('totalCompra');

            // Función para agregar nueva fila de producto
            function agregarFilaProducto() {
                const nuevaFila = document.createElement('div');
                nuevaFila.className = 'product-row row align-items-center mb-3';
                nuevaFila.innerHTML = `
                    <div class="col-md-5">
                        <select class="form-select producto-select" name="productos[]" required>
                            <option value="">Seleccionar producto</option>
                            <?php foreach ($productos as $producto): ?>
                                <option value="<?php echo $producto['id_producto']; ?>" 
                                        data-precio="<?php echo $producto['precio']; ?>">
                                    <?php echo htmlspecialchars($producto['nombre']); ?> 
                                    (Stock: <?php echo $producto['stock']; ?>)
                                </option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                    <div class="col-md-2">
                        <input type="number" class="form-control cantidad" name="cantidades[]" 
                               placeholder="Cantidad" min="1" required>
                    </div>
                    <div class="col-md-3">
                        <input type="number" class="form-control precio" name="precios_unitarios[]" 
                               step="0.01" min="0.01" placeholder="Precio unitario" required>
                    </div>
                    <div class="col-md-1">
                        <span class="subtotal">$0.00</span>
                    </div>
                    <div class="col-md-1">
                        <button type="button" class="btn btn-danger btn-sm remove-product">
                            <i class="bi bi-trash"></i>
                        </button>
                    </div>
                `;
                productosContainer.appendChild(nuevaFila);
                agregarEventListeners(nuevaFila);
                actualizarBotonesEliminar();
            }

            // Función para agregar event listeners a una fila
            function agregarEventListeners(fila) {
                const select = fila.querySelector('.producto-select');
                const cantidad = fila.querySelector('.cantidad');
                const precio = fila.querySelector('.precio');
                const subtotalSpan = fila.querySelector('.subtotal');
                const eliminarBtn = fila.querySelector('.remove-product');

                // Cuando se selecciona un producto, auto-completar el precio
                select.addEventListener('change', function() {
                    const precioBase = this.options[this.selectedIndex]?.dataset.precio;
                    if (precioBase && !precio.value) {
                        precio.value = parseFloat(precioBase).toFixed(2);
                    }
                    calcularSubtotal();
                });

                // Calcular subtotal cuando cambia cantidad o precio
                cantidad.addEventListener('input', calcularSubtotal);
                precio.addEventListener('input', calcularSubtotal);

                // Eliminar fila
                eliminarBtn.addEventListener('click', function() {
                    fila.remove();
                    calcularSubtotal();
                    actualizarBotonesEliminar();
                });
            }

            // Función para calcular subtotales y total
            function calcularSubtotal() {
                let total = 0;
                const filas = productosContainer.querySelectorAll('.product-row');

                filas.forEach(fila => {
                    const cantidad = parseFloat(fila.querySelector('.cantidad').value) || 0;
                    const precio = parseFloat(fila.querySelector('.precio').value) || 0;
                    const subtotal = cantidad * precio;

                    fila.querySelector('.subtotal').textContent = '$' + subtotal.toFixed(2);
                    total += subtotal;
                });

                totalCompraSpan.textContent = '$' + total.toFixed(2);
            }

            // Función para actualizar estado de botones eliminar
            function actualizarBotonesEliminar() {
                const filas = productosContainer.querySelectorAll('.product-row');
                const botones = productosContainer.querySelectorAll('.remove-product');

                // Deshabilitar eliminar si solo hay una fila
                botones.forEach((btn, index) => {
                    btn.disabled = filas.length === 1;
                });
            }

            // Event Listeners iniciales
            agregarProductoBtn.addEventListener('click', agregarFilaProducto);

            // Agregar listeners a la fila inicial
            document.querySelectorAll('.product-row').forEach(agregarEventListeners);
            actualizarBotonesEliminar();
        });
    </script>
</body>

</html>