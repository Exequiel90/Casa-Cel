<?php
// modules/productos/index.php
require_once '../../includes/config.php';
require_once 'access_check.php';
requireAuth(); // Solo usuarios logueados
requireVendedor(); // Solo vendedores y admin
require_once '../../includes/header.php';

// Obtener productos con sus relaciones
try {
    $sql = "SELECT p.*, c.nombre as categoria, pr.nombre as proveedor 
            FROM productos p
            LEFT JOIN categorias c ON p.id_categoria = c.id_categoria
            LEFT JOIN proveedores pr ON p.id_proveedor = pr.id_proveedor
            ORDER BY p.nombre";
    $productos = $pdo->query($sql)->fetchAll();

    // Obtener categorías para los select
    $categorias = $pdo->query("SELECT * FROM categorias WHERE activo = 1 ORDER BY nombre")->fetchAll();

    // Obtener proveedores para los select
    $proveedores = $pdo->query("SELECT * FROM proveedores ORDER BY nombre")->fetchAll();
} catch (PDOException $e) {
    $productos = [];
    $categorias = [];
    $proveedores = [];
    $_SESSION['mensaje'] = 'Error al cargar los productos: ' . $e->getMessage();
    $_SESSION['tipo_mensaje'] = 'danger';
}
?>

<div class="d-flex justify-content-between align-items-center mb-4">
    <h2><i class="bi bi-box-seam"></i> Gestión de Productos</h2>
    <button class="btn btn-success" data-bs-toggle="modal" data-bs-target="#nuevoProductoModal">
        <i class="bi bi-plus-circle"></i> Nuevo Producto
    </button>
</div>

<!-- Filtros -->
<div class="card mb-4">
    <div class="card-body">
        <div class="row g-3">
            <div class="col-md-4">
                <label class="form-label">Filtrar por categoría</label>
                <select class="form-select" id="filtroCategoria">
                    <option value="">Todas las categorías</option>
                    <?php foreach ($categorias as $cat): ?>
                        <option value="<?= $cat['id_categoria'] ?>"><?= htmlspecialchars($cat['nombre']) ?></option>
                    <?php endforeach; ?>
                </select>
            </div>
            <div class="col-md-4">
                <label class="form-label">Filtrar por proveedor</label>
                <select class="form-select" id="filtroProveedor">
                    <option value="">Todos los proveedores</option>
                    <?php foreach ($proveedores as $prov): ?>
                        <option value="<?= $prov['id_proveedor'] ?>"><?= htmlspecialchars($prov['nombre']) ?></option>
                    <?php endforeach; ?>
                </select>
            </div>
            <div class="col-md-4">
                <label class="form-label">Buscar</label>
                <input type="text" class="form-control" id="buscarProducto" placeholder="Buscar por nombre...">
            </div>
        </div>
    </div>
</div>

<!-- Tabla de productos -->
<div class="card">
    <div class="card-body">
        <div class="table-responsive">
            <table class="table table-striped table-hover mb-0" id="tablaProductos">
                <thead class="table-dark">
                    <tr>
                        <th>Imagen</th>
                        <th>ID</th>
                        <th>Nombre</th>
                        <th>Categoría</th>
                        <th>Proveedor</th>
                        <th>Precio</th>
                        <th>Stock</th>
                        <th>Estado</th>
                        <th class="text-center">Acciones</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if (empty($productos)): ?>
                        <tr>
                            <td colspan="9" class="text-center py-4">
                                <i class="bi bi-inbox fs-1 d-block mb-2"></i>
                                No hay productos registrados
                            </td>
                        </tr>
                    <?php else: ?>
                        <?php foreach ($productos as $prod): ?>
                            <tr data-categoria="<?= $prod['id_categoria'] ?>"
                                data-proveedor="<?= $prod['id_proveedor'] ?>"
                                data-nombre="<?= strtolower($prod['nombre']) ?>">
                                <td>
                                    <?php if (!empty($prod['imagen'])): ?>
                                        <img src="<?= BASE_URL ?>/img/<?= htmlspecialchars($prod['imagen']) ?>"
                                            alt="<?= htmlspecialchars($prod['nombre']) ?>"
                                            class="img-thumbnail"
                                            style="width: 50px; height: 50px; object-fit: cover;">
                                    <?php else: ?>
                                        <div class="bg-secondary text-white d-flex align-items-center justify-content-center"
                                            style="width: 50px; height: 50px;">
                                            <i class="bi bi-image"></i>
                                        </div>
                                    <?php endif; ?>
                                </td>
                                <td><?= htmlspecialchars($prod['id_producto']) ?></td>
                                <td>
                                    <strong><?= htmlspecialchars($prod['nombre']) ?></strong>
                                    <?php if (!empty($prod['descripcion'])): ?>
                                        <br><small class="text-muted"><?= htmlspecialchars(substr($prod['descripcion'], 0, 50)) ?>...</small>
                                    <?php endif; ?>
                                </td>
                                <td><?= htmlspecialchars($prod['categoria'] ?? 'Sin categoría') ?></td>
                                <td><?= htmlspecialchars($prod['proveedor'] ?? 'Sin proveedor') ?></td>
                                <td>$<?= number_format($prod['precio'], 2) ?></td>
                                <td>
                                    <span class="badge <?= $prod['stock'] > 0 ? 'bg-success' : 'bg-danger' ?>">
                                        <?= $prod['stock'] ?>
                                    </span>
                                </td>
                                <td>
                                    <span class="badge <?= $prod['activo'] ? 'bg-success' : 'bg-secondary' ?>">
                                        <?= $prod['activo'] ? 'Activo' : 'Inactivo' ?>
                                    </span>
                                </td>
                                <td class="text-center">
                                    <button class="btn btn-sm btn-info ver-producto"
                                        data-id="<?= $prod['id_producto'] ?>"
                                        title="Ver detalle">
                                        <i class="bi bi-eye"></i>
                                    </button>
                                    <button class="btn btn-sm btn-warning editar-producto"
                                        data-id="<?= $prod['id_producto'] ?>"
                                        title="Editar producto">
                                        <i class="bi bi-pencil"></i>
                                    </button>
                                    <button class="btn btn-sm btn-danger eliminar-producto"
                                        data-id="<?= $prod['id_producto'] ?>"
                                        title="Eliminar producto">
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

<!-- Modal para nuevo producto -->
<div class="modal fade" id="nuevoProductoModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-lg">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">
                    <i class="bi bi-box-seam"></i> Nuevo Producto
                </h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <form id="formNuevoProducto" action="guardar.php" method="POST" enctype="multipart/form-data" novalidate>
                <div class="modal-body">
                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label for="nombre" class="form-label">Nombre <span class="text-danger">*</span></label>
                            <input type="text" class="form-control" id="nombre" name="nombre" required>
                            <div class="invalid-feedback">Por favor ingrese el nombre del producto.</div>
                        </div>
                        <div class="col-md-6 mb-3">
                            <label for="precio" class="form-label">Precio <span class="text-danger">*</span></label>
                            <input type="number" class="form-control" id="precio" name="precio"
                                step="0.01" min="0" required>
                            <div class="invalid-feedback">Por favor ingrese un precio válido.</div>
                        </div>
                        <div class="col-md-6 mb-3">
                            <label for="categoria" class="form-label">Categoría <span class="text-danger">*</span></label>
                            <select class="form-select" id="categoria" name="id_categoria" required>
                                <option value="">Seleccione una categoría</option>
                                <?php
                                $categorias = $pdo->query("SELECT * FROM categorias WHERE activo = 1 ORDER BY nombre")->fetchAll();
                                foreach ($categorias as $cat): ?>
                                    <option value="<?= $cat['id_categoria'] ?>"><?= htmlspecialchars($cat['nombre']) ?></option>
                                <?php endforeach; ?>
                            </select>
                            <div class="invalid-feedback">Por favor seleccione una categoría.</div>
                        </div>
                        <div class="col-md-6 mb-3">
                            <label for="proveedor" class="form-label">Proveedor <span class="text-danger">*</span></label>
                            <select class="form-select" id="proveedor" name="id_proveedor" required>
                                <option value="">Seleccione un proveedor</option>
                                <?php
                                $proveedores = $pdo->query("SELECT * FROM proveedores ORDER BY nombre")->fetchAll();
                                foreach ($proveedores as $prov): ?>
                                    <option value="<?= $prov['id_proveedor'] ?>"><?= htmlspecialchars($prov['nombre']) ?></option>
                                <?php endforeach; ?>
                            </select>
                            <div class="invalid-feedback">Por favor seleccione un proveedor.</div>
                        </div>
                        <div class="col-md-6 mb-3">
                            <label for="stock" class="form-label">Stock Inicial <span class="text-danger">*</span></label>
                            <input type="number" class="form-control" id="stock" name="stock"
                                min="0" value="0" required>
                            <div class="invalid-feedback">Por favor ingrese el stock inicial.</div>
                        </div>
                        <div class="col-md-6 mb-3">
                            <label for="activo" class="form-label">Estado</label>
                            <select class="form-select" id="activo" name="activo">
                                <option value="1">Activo</option>
                                <option value="0">Inactivo</option>
                            </select>
                        </div>
                        <div class="col-12 mb-3">
                            <label for="descripcion" class="form-label">Descripción</label>
                            <textarea class="form-control" id="descripcion" name="descripcion" rows="3" placeholder="Descripción del producto..."></textarea>
                        </div>
                        <div class="col-12 mb-3">
                            <label for="imagen" class="form-label">Imagen del producto</label>
                            <input type="file" class="form-control" id="imagen" name="imagen"
                                accept="image/jpeg,image/png,image/jpg,image/webp">
                            <small class="text-muted">Formatos permitidos: JPG, JPEG, PNG, WEBP. Tamaño máximo: 2MB</small>
                            <div id="preview-container" class="mt-2 text-center"></div>
                        </div>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancelar</button>
                    <button type="submit" class="btn btn-primary">
                        <i class="bi bi-check-lg"></i> Guardar Producto
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>

<script>
    // Preview de imagen
    document.getElementById('imagen').addEventListener('change', function(e) {
        const preview = document.getElementById('preview-container');
        preview.innerHTML = '';

        if (this.files && this.files[0]) {
            const reader = new FileReader();

            reader.onload = function(e) {
                const img = document.createElement('img');
                img.src = e.target.result;
                img.className = 'img-thumbnail';
                img.style.maxHeight = '200px';
                preview.appendChild(img);
            }

            reader.readAsDataURL(this.files[0]);
        }
    });

    // Validación del formulario
    document.getElementById('formNuevoProducto').addEventListener('submit', function(e) {
        if (!this.checkValidity()) {
            e.preventDefault();
            e.stopPropagation();
        }
        this.classList.add('was-validated');
    });
</script>

<!-- Modal para editar producto -->
<div class="modal fade" id="editarProductoModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-lg">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">
                    <i class="bi bi-pencil-square"></i> Editar Producto
                </h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <form id="formEditarProducto" enctype="multipart/form-data" novalidate>
                <input type="hidden" id="edit_id" name="id">
                <input type="hidden" id="edit_imagen_actual" name="imagen_actual">
                <div class="modal-body">
                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label for="edit_nombre" class="form-label">Nombre <span class="text-danger">*</span></label>
                            <input type="text" class="form-control" id="edit_nombre" name="nombre" required>
                            <div class="invalid-feedback">Por favor ingrese el nombre del producto.</div>
                        </div>
                        <div class="col-md-6 mb-3">
                            <label for="edit_precio" class="form-label">Precio <span class="text-danger">*</span></label>
                            <input type="number" class="form-control" id="edit_precio" name="precio"
                                step="0.01" min="0" required>
                            <div class="invalid-feedback">Por favor ingrese un precio válido.</div>
                        </div>
                        <div class="col-md-6 mb-3">
                            <label for="edit_categoria" class="form-label">Categoría <span class="text-danger">*</span></label>
                            <select class="form-select" id="edit_categoria" name="id_categoria" required>
                                <option value="">Seleccione una categoría</option>
                                <?php foreach ($categorias as $cat): ?>
                                    <option value="<?= $cat['id_categoria'] ?>"><?= htmlspecialchars($cat['nombre']) ?></option>
                                <?php endforeach; ?>
                            </select>
                            <div class="invalid-feedback">Por favor seleccione una categoría.</div>
                        </div>
                        <div class="col-md-6 mb-3">
                            <label for="edit_proveedor" class="form-label">Proveedor <span class="text-danger">*</span></label>
                            <select class="form-select" id="edit_proveedor" name="id_proveedor" required>
                                <option value="">Seleccione un proveedor</option>
                                <?php foreach ($proveedores as $prov): ?>
                                    <option value="<?= $prov['id_proveedor'] ?>"><?= htmlspecialchars($prov['nombre']) ?></option>
                                <?php endforeach; ?>
                            </select>
                            <div class="invalid-feedback">Por favor seleccione un proveedor.</div>
                        </div>
                        <div class="col-md-6 mb-3">
                            <label for="edit_stock" class="form-label">Stock <span class="text-danger">*</span></label>
                            <input type="number" class="form-control" id="edit_stock" name="stock"
                                min="0" required>
                            <div class="invalid-feedback">Por favor ingrese el stock.</div>
                        </div>
                        <div class="col-md-6 mb-3">
                            <label for="edit_activo" class="form-label">Estado</label>
                            <select class="form-select" id="edit_activo" name="activo">
                                <option value="1">Activo</option>
                                <option value="0">Inactivo</option>
                            </select>
                        </div>
                        <div class="col-12 mb-3">
                            <label for="edit_descripcion" class="form-label">Descripción</label>
                            <textarea class="form-control" id="edit_descripcion" name="descripcion" rows="3"></textarea>
                        </div>
                        <div class="col-12 mb-3">
                            <label class="form-label">Imagen actual</label>
                            <div id="imagen-actual-container"></div>
                        </div>
                        <div class="col-12 mb-3">
                            <label for="edit_imagen" class="form-label">Cambiar imagen</label>
                            <input type="file" class="form-control" id="edit_imagen" name="imagen"
                                accept="image/jpeg,image/png,image/jpg">
                            <small class="text-muted">Dejar vacío para mantener la imagen actual</small>
                            <div id="edit-preview-container" class="mt-2"></div>
                        </div>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">
                        <i class="bi bi-x-circle"></i> Cancelar
                    </button>
                    <button type="submit" class="btn btn-primary">
                        <i class="bi bi-save"></i> Actualizar Producto
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>

<!-- Modal para ver detalle -->
<div class="modal fade" id="verProductoModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-lg">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">
                    <i class="bi bi-info-circle"></i> Detalle del Producto
                </h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body" id="detalle-producto-content">
                <!-- El contenido se cargará dinámicamente -->
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cerrar</button>
            </div>
        </div>
    </div>
</div>

<?php require_once '../../includes/footer.php'; ?>