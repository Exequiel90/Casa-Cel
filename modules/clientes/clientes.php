<?php
require_once '../../includes/config.php';
require_once 'access_check.php';
require_once '../../includes/header.php';

// Obtener lista de clientes
try {
    $stmt = $pdo->query("SELECT * FROM clientes ORDER BY apellido, nombre");
    $clientes = $stmt->fetchAll();
} catch (PDOException $e) {
    $clientes = [];
    $_SESSION['mensaje'] = 'Error al cargar los clientes: ' . $e->getMessage();
    $_SESSION['tipo_mensaje'] = 'danger';
}
?>

<div class="d-flex justify-content-between align-items-center mb-4">
    <h2><i class="bi bi-people"></i> Gestión de Clientes</h2>
    <button class="btn btn-success" data-bs-toggle="modal" data-bs-target="#nuevoClienteModal">
        <i class="bi bi-plus-circle"></i> Nuevo Cliente
    </button>
</div>

<div class="card">
    <div class="card-body">
        <div class="table-responsive">
            <table class="table table-striped table-hover mb-0">
                <thead class="table-dark">
                    <tr>
                        <th>ID</th>
                        <th>Nombre</th>
                        <th>Apellido</th>
                        <th>DNI</th>
                        <th>Contacto</th>
                        <th class="text-center">Acciones</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if (empty($clientes)): ?>
                        <tr>
                            <td colspan="6" class="text-center py-4">
                                <i class="bi bi-inbox fs-1 d-block mb-2"></i>
                                No hay clientes registrados
                            </td>
                        </tr>
                    <?php else: ?>
                        <?php foreach ($clientes as $cliente): ?>
                            <tr>
                                <td><?= htmlspecialchars($cliente['id_cliente']) ?></td>
                                <td><?= htmlspecialchars($cliente['nombre']) ?></td>
                                <td><?= htmlspecialchars($cliente['apellido']) ?></td>
                                <td><?= htmlspecialchars($cliente['dni']) ?></td>
                                <td><?= htmlspecialchars($cliente['contacto']) ?></td>
                                <td class="text-center">
                                    <button class="btn btn-sm btn-warning editar-cliente"
                                        data-id="<?= $cliente['id_cliente'] ?>"
                                        title="Editar cliente">
                                        <i class="bi bi-pencil"></i>
                                    </button>
                                    <button class="btn btn-sm btn-danger eliminar-cliente"
                                        data-id="<?= $cliente['id_cliente'] ?>"
                                        title="Eliminar cliente">
                                        <i class="bi bi-trash"></i>
                                    </button>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>

<!-- Modal para nuevo cliente -->
<div class="modal fade" id="nuevoClienteModal" tabindex="-1" aria-labelledby="nuevoClienteModalLabel" aria-hidden="true">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="nuevoClienteModalLabel">
                    <i class="bi bi-person-plus"></i> Nuevo Cliente
                </h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <form id="formNuevoCliente" novalidate>
                <div class="modal-body">
                    <div class="mb-3">
                        <label for="nombre" class="form-label">Nombre <span class="text-danger">*</span></label>
                        <input type="text" class="form-control" id="nombre" name="nombre" required>
                        <div class="invalid-feedback">Por favor ingrese el nombre.</div>
                    </div>
                    <div class="mb-3">
                        <label for="apellido" class="form-label">Apellido <span class="text-danger">*</span></label>
                        <input type="text" class="form-control" id="apellido" name="apellido" required>
                        <div class="invalid-feedback">Por favor ingrese el apellido.</div>
                    </div>
                    <div class="mb-3">
                        <label for="dni" class="form-label">DNI <span class="text-danger">*</span></label>
                        <input type="text" class="form-control" id="dni" name="dni"
                            pattern="[0-9]{7,8}" maxlength="8" required>
                        <div class="invalid-feedback">Por favor ingrese un DNI válido (7-8 dígitos).</div>
                    </div>
                    <div class="mb-3">
                        <label for="contacto" class="form-label">Contacto <span class="text-danger">*</span></label>
                        <input type="text" class="form-control" id="contacto" name="contacto"
                            placeholder="Teléfono o email" required>
                        <div class="invalid-feedback">Por favor ingrese un contacto.</div>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">
                        <i class="bi bi-x-circle"></i> Cancelar
                    </button>
                    <button type="submit" class="btn btn-primary">
                        <i class="bi bi-save"></i> Guardar
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>

<!-- Modal para editar cliente -->
<div class="modal fade" id="editarClienteModal" tabindex="-1" aria-labelledby="editarClienteModalLabel" aria-hidden="true">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="editarClienteModalLabel">
                    <i class="bi bi-pencil-square"></i> Editar Cliente
                </h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <form id="formEditarCliente" novalidate>
                <input type="hidden" id="edit_id" name="id">
                <div class="modal-body">
                    <div class="mb-3">
                        <label for="edit_nombre" class="form-label">Nombre <span class="text-danger">*</span></label>
                        <input type="text" class="form-control" id="edit_nombre" name="nombre" required>
                        <div class="invalid-feedback">Por favor ingrese el nombre.</div>
                    </div>
                    <div class="mb-3">
                        <label for="edit_apellido" class="form-label">Apellido <span class="text-danger">*</span></label>
                        <input type="text" class="form-control" id="edit_apellido" name="apellido" required>
                        <div class="invalid-feedback">Por favor ingrese el apellido.</div>
                    </div>
                    <div class="mb-3">
                        <label for="edit_dni" class="form-label">DNI <span class="text-danger">*</span></label>
                        <input type="text" class="form-control" id="edit_dni" name="dni"
                            pattern="[0-9]{7,8}" maxlength="8" required>
                        <div class="invalid-feedback">Por favor ingrese un DNI válido (7-8 dígitos).</div>
                    </div>
                    <div class="mb-3">
                        <label for="edit_contacto" class="form-label">Contacto <span class="text-danger">*</span></label>
                        <input type="text" class="form-control" id="edit_contacto" name="contacto" required>
                        <div class="invalid-feedback">Por favor ingrese un contacto.</div>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">
                        <i class="bi bi-x-circle"></i> Cancelar
                    </button>
                    <button type="submit" class="btn btn-primary">
                        <i class="bi bi-save"></i> Actualizar
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>

<?php require_once '../../includes/footer.php'; ?>