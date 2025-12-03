<?php
require_once __DIR__ . '/../../includes/config.php';
require_once 'access_check.php';
require_once __DIR__ . '/../../includes/header.php';

// Obtener productos para el select
$productos = $pdo->query("SELECT id_producto, nombre, precio FROM productos ORDER BY nombre")->fetchAll();
?>

<div class="container mt-4">
    <h2>Nueva Venta</h2>

    <form id="formNuevaVenta" method="post" action="procesar_venta.php">
        <!-- Sección de datos del cliente -->
        <div class="card mb-4 shadow-sm">
            <div class="card-header bg-primary text-white">
                <h5><i class="bi bi-person"></i> Datos del Cliente</h5>
            </div>
            <div class="card-body">
                <div class="row g-3">
                    <div class="col-md-6">
                        <div class="form-group">
                            <label class="form-label">Cliente existente</label>
                            <select class="form-select" id="cliente_existente" name="id_cliente">
                                <option value="">Seleccionar cliente...</option>
                                <?php
                                $clientes = $pdo->query("SELECT id_cliente, nombre, apellido FROM clientes ORDER BY apellido")->fetchAll();
                                foreach ($clientes as $cliente): ?>
                                    <option value="<?= $cliente['id_cliente'] ?>">
                                        <?= htmlspecialchars($cliente['apellido'] . ', ' . $cliente['nombre']) ?>
                                    </option>
                                <?php endforeach; ?>
                            </select>
                        </div>
                    </div>
                    <div class="col-md-6 d-flex align-items-center justify-content-center">
                        <p class="mb-0 text-muted">- O -</p>
                    </div>
                    <div class="col-md-6">
                        <div class="form-group">
                            <label class="form-label">Registrar nuevo cliente</label>
                            <button type="button" class="btn btn-outline-primary w-100"
                                data-bs-toggle="collapse" data-bs-target="#nuevoClienteSection">
                                <i class="bi bi-person-plus"></i> Nuevo Cliente
                            </button>
                        </div>
                    </div>
                </div>

                <!-- Formulario para nuevo cliente (oculto inicialmente) -->
                <div class="collapse mt-3" id="nuevoClienteSection">
                    <div class="card card-body bg-light">
                        <h6 class="mb-3">Datos del Nuevo Cliente</h6>
                        <div class="row g-3">
                            <div class="col-md-6">
                                <label for="nombre" class="form-label">Nombre*</label>
                                <input type="text" class="form-control" name="cliente[nombre]" required>
                            </div>
                            <div class="col-md-6">
                                <label for="apellido" class="form-label">Apellido*</label>
                                <input type="text" class="form-control" name="cliente[apellido]" required>
                            </div>
                            <div class="col-md-6">
                                <label for="dni" class="form-label">DNI*</label>
                                <input type="text" class="form-control" name="cliente[dni]" required>
                            </div>
                            <div class="col-md-6">
                                <label for="contacto" class="form-label">Contacto*</label>
                                <input type="text" class="form-control" name="cliente[contacto]" required>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Sección de productos de la venta -->
        <div class="card mb-4 shadow-sm">
            <div class="card-header bg-primary text-white">
                <h5><i class="bi bi-cart"></i> Productos</h5>
            </div>
            <div class="card-body">
                <div id="productos-container">
                    <!-- Los productos se añadirán dinámicamente con JavaScript -->
                </div>
                <button type="button" class="btn btn-success mt-3" id="agregar-producto">
                    <i class="bi bi-plus-circle"></i> Añadir Producto
                </button>
            </div>
        </div>

        <!-- Totales y observaciones -->
        <div class="row">
            <div class="col-md-6">
                <div class="card mb-4 shadow-sm">
                    <div class="card-header bg-primary text-white">
                        <h5><i class="bi bi-credit-card"></i> Pago</h5>
                    </div>
                    <div class="card-body">
                        <div class="mb-3">
                            <label class="form-label">Método de Pago</label>
                            <select class="form-select" name="metodo_pago">
                                <option value="efectivo">Efectivo</option>
                                <option value="tarjeta">Tarjeta</option>
                                <option value="transferencia">Transferencia</option>
                            </select>
                        </div>
                        <div class="mb-3">
                            <label class="form-label">Total</label>
                            <input type="text" class="form-control" id="total-venta" name="total" readonly>
                        </div>
                    </div>
                </div>
            </div>
            <div class="col-md-6">
                <div class="mb-3">
                    <label class="form-label">Observaciones</label>
                    <textarea class="form-control" name="observaciones" rows="5"></textarea>
                </div>
            </div>
        </div>

        <div class="d-grid gap-2 d-md-flex justify-content-md-end">
            <button type="submit" class="btn btn-primary btn-lg">
                <i class="bi bi-save"></i> Registrar Venta
            </button>
        </div>
    </form>
</div>

<!-- Template para filas de productos (usado por JavaScript) -->
<template id="producto-template">
    <div class="row producto-item mb-3">
        <div class="col-md-5">
            <select class="form-select producto-select" name="productos[id][]" required>
                <option value="">Seleccionar producto...</option>
                <?php foreach ($productos as $producto): ?>
                    <option value="<?= $producto['id_producto'] ?>"
                        data-precio="<?= $producto['precio'] ?>">
                        <?= htmlspecialchars($producto['nombre']) ?> - $<?= number_format($producto['precio'], 2) ?>
                    </option>
                <?php endforeach; ?>
            </select>
        </div>
        <div class="col-md-3">
            <input type="number" class="form-control cantidad" name="productos[cantidad][]" min="1" value="1" required>
        </div>
        <div class="col-md-3">
            <input type="text" class="form-control precio" readonly>
        </div>
        <div class="col-md-1">
            <button type="button" class="btn btn-danger btn-sm quitar-producto">
                <i class="bi bi-trash"></i>
            </button>
        </div>
    </div>
</template>

<script src="<?php echo $base_url; ?>js/compras.js"></script>

<?php require_once __DIR__ . '/../../includes/footer.php'; ?>