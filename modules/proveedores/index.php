<?php
// modules/proveedores/index.php
require_once '../../includes/config.php';
require_once 'access_check.php';
require_once '../../includes/header.php';

// Obtener lista de proveedores con información de localidad y provincia
try {
    $sql = "SELECT p.*, l.nombre as localidad, pr.nombre as provincia 
            FROM proveedores p
            LEFT JOIN localidades l ON p.id_localidad = l.id_localidad
            LEFT JOIN provincias pr ON l.id_provincia = pr.id_provincia
            ORDER BY p.nombre";
    $proveedores = $pdo->query($sql)->fetchAll();

    // Obtener provincias para los select
    $provincias = $pdo->query("SELECT * FROM provincias ORDER BY nombre")->fetchAll();
} catch (PDOException $e) {
    $proveedores = [];
    $provincias = [];
    $_SESSION['mensaje'] = 'Error al cargar los proveedores: ' . $e->getMessage();
    $_SESSION['tipo_mensaje'] = 'danger';
}
?>

<div class="d-flex justify-content-between align-items-center mb-4">
    <h2><i class="bi bi-truck"></i> Gestión de Proveedores</h2>
    <button class="btn btn-success" data-bs-toggle="modal" data-bs-target="#nuevoProveedorModal">
        <i class="bi bi-plus-circle"></i> Nuevo Proveedor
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
                        <th>Contacto</th>
                        <th>Situación Fiscal</th>
                        <th>Localidad</th>
                        <th>Provincia</th>
                        <th class="text-center">Acciones</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if (empty($proveedores)): ?>
                        <tr>
                            <td colspan="7" class="text-center py-4">
                                <i class="bi bi-inbox fs-1 d-block mb-2"></i>
                                No hay proveedores registrados
                            </td>
                        </tr>
                    <?php else: ?>
                        <?php foreach ($proveedores as $proveedor): ?>
                            <tr>
                                <td><?= htmlspecialchars($proveedor['id_proveedor']) ?></td>
                                <td><?= htmlspecialchars($proveedor['nombre']) ?></td>
                                <td><?= htmlspecialchars($proveedor['contacto']) ?></td>
                                <td><?= htmlspecialchars($proveedor['situacion_fiscal']) ?></td>
                                <td><?= htmlspecialchars($proveedor['localidad'] ?? 'N/A') ?></td>
                                <td><?= htmlspecialchars($proveedor['provincia'] ?? 'N/A') ?></td>
                                <td class="text-center">
                                    <button class="btn btn-sm btn-warning editar-proveedor"
                                        data-id="<?= $proveedor['id_proveedor'] ?>"
                                        title="Editar proveedor">
                                        <i class="bi bi-pencil"></i>
                                    </button>
                                    <button class="btn btn-sm btn-danger eliminar-proveedor"
                                        data-id="<?= $proveedor['id_proveedor'] ?>"
                                        title="Eliminar proveedor">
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

<!-- Modal para nuevo proveedor -->
<div class="modal fade" id="nuevoProveedorModal" tabindex="-1" aria-labelledby="nuevoProveedorModalLabel" aria-hidden="true">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="nuevoProveedorModalLabel">
                    <i class="bi bi-truck"></i> Nuevo Proveedor
                </h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <form id="formNuevoProveedor" novalidate>
                <div class="modal-body">
                    <div class="mb-3">
                        <label for="nombre" class="form-label">Nombre <span class="text-danger">*</span></label>
                        <input type="text" class="form-control" id="nombre" name="nombre" required>
                        <div class="invalid-feedback">Por favor ingrese el nombre del proveedor.</div>
                    </div>
                    <div class="mb-3">
                        <label for="contacto" class="form-label">Contacto <span class="text-danger">*</span></label>
                        <input type="text" class="form-control" id="contacto" name="contacto"
                            placeholder="Teléfono o email" required>
                        <div class="invalid-feedback">Por favor ingrese un contacto.</div>
                    </div>
                    <div class="mb-3">
                        <label for="situacion_fiscal" class="form-label">Situación Fiscal <span class="text-danger">*</span></label>
                        <select class="form-select" id="situacion_fiscal" name="situacion_fiscal" required>
                            <option value="">Seleccione...</option>
                            <option value="Responsable Inscripto">Responsable Inscripto</option>
                            <option value="Monotributista">Monotributista</option>
                            <option value="Exento">Exento</option>
                            <option value="Consumidor Final">Consumidor Final</option>
                        </select>
                        <div class="invalid-feedback">Por favor seleccione una situación fiscal.</div>
                    </div>
                    <div class="mb-3">
                        <label for="pais" class="form-label">País <span class="text-danger">*</span></label>
                        <input type="text" class="form-control" id="pais" name="pais" value="Argentina" required>
                        <div class="invalid-feedback">Por favor ingrese el país.</div>
                    </div>
                    <div class="mb-3">
                        <label for="provincia" class="form-label">Provincia <span class="text-danger">*</span></label>
                        <select class="form-select" id="provincia" name="provincia" required>
                            <option value="">Seleccione una provincia</option>
                            <?php foreach ($provincias as $provincia): ?>
                                <option value="<?= $provincia['id_provincia'] ?>">
                                    <?= htmlspecialchars($provincia['nombre']) ?>
                                </option>
                            <?php endforeach; ?>
                        </select>
                        <div class="invalid-feedback">Por favor seleccione una provincia.</div>
                    </div>
                    <div class="mb-3">
                        <label for="localidad" class="form-label">Localidad <span class="text-danger">*</span></label>
                        <select class="form-select" id="localidad" name="localidad" required disabled>
                            <option value="">Primero seleccione una provincia</option>
                        </select>
                        <div class="invalid-feedback">Por favor seleccione una localidad.</div>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">
                        <i class="bi bi-x-circle"></i> Cancelar
                    </button>
                    <button type="submit" class="btn btn-primary">
                        <i class="bi bi-save"></i> Guardar Proveedor
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>

<!-- Modal para editar proveedor -->
<div class="modal fade" id="editarProveedorModal" tabindex="-1" aria-labelledby="editarProveedorModalLabel" aria-hidden="true">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="editarProveedorModalLabel">
                    <i class="bi bi-pencil-square"></i> Editar Proveedor
                </h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <form id="formEditarProveedor" novalidate>
                <input type="hidden" id="edit_id" name="id">
                <div class="modal-body">
                    <div class="mb-3">
                        <label for="edit_nombre" class="form-label">Nombre <span class="text-danger">*</span></label>
                        <input type="text" class="form-control" id="edit_nombre" name="nombre" required>
                        <div class="invalid-feedback">Por favor ingrese el nombre del proveedor.</div>
                    </div>
                    <div class="mb-3">
                        <label for="edit_contacto" class="form-label">Contacto <span class="text-danger">*</span></label>
                        <input type="text" class="form-control" id="edit_contacto" name="contacto" required>
                        <div class="invalid-feedback">Por favor ingrese un contacto.</div>
                    </div>
                    <div class="mb-3">
                        <label for="edit_situacion_fiscal" class="form-label">Situación Fiscal <span class="text-danger">*</span></label>
                        <select class="form-select" id="edit_situacion_fiscal" name="situacion_fiscal" required>
                            <option value="Responsable Inscripto">Responsable Inscripto</option>
                            <option value="Monotributista">Monotributista</option>
                            <option value="Exento">Exento</option>
                            <option value="Consumidor Final">Consumidor Final</option>
                        </select>
                        <div class="invalid-feedback">Por favor seleccione una situación fiscal.</div>
                    </div>
                    <div class="mb-3">
                        <label for="edit_pais" class="form-label">País <span class="text-danger">*</span></label>
                        <input type="text" class="form-control" id="edit_pais" name="pais" required>
                        <div class="invalid-feedback">Por favor ingrese el país.</div>
                    </div>
                    <div class="mb-3">
                        <label for="edit_provincia" class="form-label">Provincia <span class="text-danger">*</span></label>
                        <select class="form-select" id="edit_provincia" name="provincia" required>
                            <option value="">Seleccione una provincia</option>
                            <?php foreach ($provincias as $provincia): ?>
                                <option value="<?= $provincia['id_provincia'] ?>">
                                    <?= htmlspecialchars($provincia['nombre']) ?>
                                </option>
                            <?php endforeach; ?>
                        </select>
                        <div class="invalid-feedback">Por favor seleccione una provincia.</div>
                    </div>
                    <div class="mb-3">
                        <label for="edit_localidad" class="form-label">Localidad <span class="text-danger">*</span></label>
                        <select class="form-select" id="edit_localidad" name="localidad" required>
                            <option value="">Cargando localidades...</option>
                        </select>
                        <div class="invalid-feedback">Por favor seleccione una localidad.</div>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">
                        <i class="bi bi-x-circle"></i> Cancelar
                    </button>
                    <button type="submit" class="btn btn-primary">
                        <i class="bi bi-save"></i> Actualizar Proveedor
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>

<?php require_once '../../includes/footer.php'; ?>