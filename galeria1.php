<?php
require_once 'includes/config.php';
require_once 'includes/header.php';

// En galeria.php - agregar al inicio
$is_galeria_page = true;

// DEBUG: Verificar si el CSS se carga
echo "<!-- Debug: BASE_URL = " . BASE_URL . " -->";
echo "<!-- Debug: CSS Path = " . BASE_URL . "/css/styles.css -->";

// Obtener categorías con productos
$categorias = $pdo->query("
    SELECT c.id_categoria, c.nombre as categoria_nombre, 
           p.id_producto, p.nombre, p.precio, p.imagen, p.descripcion, p.stock
    FROM categorias c
    LEFT JOIN productos p ON c.id_categoria = p.id_categoria AND p.activo = 1
    WHERE c.activo = 1
    ORDER BY c.nombre, p.nombre
")->fetchAll();

// Agrupar por categoría
$productosPorCategoria = [];
foreach ($categorias as $item) {
    if ($item['id_producto']) {
        $productosPorCategoria[$item['categoria_nombre']][] = $item;
    }
}

// Función para verificar si la imagen existe
function getImagePath($imagen)
{
    if (empty($imagen)) {
        return false;
    }

    $image_path = $_SERVER['DOCUMENT_ROOT'] . parse_url(BASE_URL, PHP_URL_PATH) . '/img/' . $imagen;
    return file_exists($image_path) ? BASE_URL . '/img/' . $imagen : false;
}
?>

<body class="galeria-page">
    <div class="galeria-container">
        <h1 class="text-center galeria-title">
            <i class="bi bi-images"></i> Galería de Productos
        </h1>

        <?php if (empty($productosPorCategoria)): ?>
            <div class="galeria-empty">
                <i class="bi bi-inbox"></i>
                <h3>No hay productos disponibles</h3>
                <p class="text-muted">No se encontraron productos para mostrar en la galería.</p>
            </div>
        <?php endif; ?>

        <?php foreach ($productosPorCategoria as $categoria => $productos): ?>
            <div class="categoria-section">
                <h2 class="categoria-title"><?= htmlspecialchars($categoria) ?></h2>

                <div id="carousel-<?= preg_replace('/[^a-z0-9]/', '-', strtolower($categoria)) ?>"
                    class="carousel slide galeria-carousel" data-bs-ride="carousel">

                    <div class="carousel-inner">
                        <?php
                        $chunks = array_chunk($productos, 4); // 4 productos por slide
                        foreach ($chunks as $index => $chunk):
                        ?>
                            <div class="carousel-item <?= $index === 0 ? 'active' : '' ?>">
                                <div class="row g-4">
                                    <?php foreach ($chunk as $producto):
                                        $imagen_url = getImagePath($producto['imagen']);
                                    ?>
                                        <div class="col-md-3 col-6">
                                            <div class="product-card h-100" data-categoria="<?= htmlspecialchars($categoria) ?>">
                                                <?php if ($imagen_url): ?>
                                                    <img src="<?= $imagen_url ?>"
                                                        class="product-image card-img-top"
                                                        alt="<?= htmlspecialchars($producto['nombre']) ?>"
                                                        onerror="this.style.display='none'; this.nextElementSibling.style.display='flex';">
                                                    <div class="product-placeholder card-img-top" style="display: none;">
                                                        <i class="bi bi-image"></i>
                                                    </div>
                                                <?php else: ?>
                                                    <div class="product-placeholder card-img-top">
                                                        <i class="bi bi-image"></i>
                                                    </div>
                                                <?php endif; ?>

                                                <div class="product-card-body">
                                                    <h5 class="product-card-title"><?= htmlspecialchars($producto['nombre']) ?></h5>
                                                    <p class="product-card-text">
                                                        <?= htmlspecialchars(substr($producto['descripcion'] ?? 'Sin descripción', 0, 100)) ?>...
                                                    </p>
                                                    <div class="d-flex justify-content-between align-items-center">
                                                        <span class="product-card-price">$<?= number_format($producto['precio'], 2) ?></span>
                                                        <small class="product-card-stock">Stock: <?= $producto['stock'] ?? 0 ?></small>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    <?php endforeach; ?>
                                </div>
                            </div>
                        <?php endforeach; ?>
                    </div>

                    <?php if (count($chunks) > 1): ?>
                        <button class="carousel-control-prev" type="button"
                            data-bs-target="#carousel-<?= preg_replace('/[^a-z0-9]/', '-', strtolower($categoria)) ?>"
                            data-bs-slide="prev">
                            <span class="carousel-control-prev-icon"></span>
                            <span class="visually-hidden">Anterior</span>
                        </button>
                        <button class="carousel-control-next" type="button"
                            data-bs-target="#carousel-<?= preg_replace('/[^a-z0-9]/', '-', strtolower($categoria)) ?>"
                            data-bs-slide="next">
                            <span class="carousel-control-next-icon"></span>
                            <span class="visually-hidden">Siguiente</span>
                        </button>
                    <?php endif; ?>
                </div>

                <?php if (count($chunks) > 1): ?>
                    <div class="text-center mt-3">
                        <small class="text-muted">Desliza para ver más productos de <?= htmlspecialchars($categoria) ?></small>
                    </div>
                <?php endif; ?>
            </div>
        <?php endforeach; ?>

        <!-- Información adicional -->
        <div class="row mt-5">
            <div class="col-12 text-center">
                <div class="card border-0 bg-light">
                    <div class="card-body py-4">
                        <h4><i class="bi bi-info-circle text-primary"></i> ¿No encuentras lo que buscas?</h4>
                        <p class="mb-3">Contáctanos para más información sobre nuestros productos y disponibilidad.</p>
                        <a href="<?= BASE_URL ?>/modules/productos/index.php" class="btn btn-primary me-2">
                            <i class="bi bi-box"></i> Ver Todos los Productos
                        </a>
                        <a href="<?= BASE_URL ?>/index.php" class="btn btn-outline-primary">
                            <i class="bi bi-house"></i> Volver al Inicio
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <?php require_once 'includes/footer.php'; ?>