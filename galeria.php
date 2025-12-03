<?php
require_once 'includes/config.php';
require_once 'includes/header.php';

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

    $image_path = $_SERVER['DOCUMENT_ROOT'] . parse_url(BASE_URL, PHP_URL_PATH) . '/uploads/' . $imagen;
    return file_exists($image_path) ? BASE_URL . '/uploads/' . $imagen : false;
}
?>

<!DOCTYPE html>
<html lang="es">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Galería de Productos - Casa Cel</title>

    <!-- Bootstrap CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <!-- Bootstrap Icons -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.0/font/bootstrap-icons.css">

    <style>
        /* ===== ESTILOS GALERÍA - INLINE PARA GARANTIZAR QUE CARGUEN ===== */
        body {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%) !important;
            min-height: 100vh;
            padding-bottom: 50px;
        }

        .galeria-container {
            background: rgba(255, 255, 255, 0.95);
            border-radius: 25px;
            padding: 40px;
            margin-top: 30px;
            margin-bottom: 30px;
            box-shadow: 0 20px 40px rgba(0, 0, 0, 0.1);
            backdrop-filter: blur(10px);
            border: 1px solid rgba(255, 255, 255, 0.6);
        }

        /* TARJETAS DE PRODUCTO */
        .product-card {
            transition: all 0.4s cubic-bezier(0.175, 0.885, 0.32, 1.275) !important;
            border: none !important;
            border-radius: 20px !important;
            overflow: hidden;
            cursor: pointer;
            position: relative;
            background: linear-gradient(145deg, #ffffff, #f8f9fa);
            box-shadow: 8px 8px 20px rgba(0, 0, 0, 0.08) !important;
            border: 1px solid rgba(255, 255, 255, 0.7) !important;
            margin-bottom: 1.5rem;
            z-index: 2;
            /* IMPORTANTE: z-index reducido */
        }

        .product-card:hover {
            transform: translateY(-15px) scale(1.04) !important;
            background: linear-gradient(145deg, #ffffff, #f0f8ff) !important;
            box-shadow: 20px 20px 40px rgba(0, 0, 0, 0.15) !important;
            border: 1px solid rgba(0, 123, 255, 0.3) !important;
            z-index: 10;
            /* IMPORTANTE: z-index reducido */
        }

        /* Efecto de brillo superior */
        .product-card::before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            right: 0;
            height: 4px;
            background: linear-gradient(90deg, #007bff, #6f42c1, #28a745);
            opacity: 0;
            transition: opacity 0.3s ease;
            z-index: 3;
        }

        .product-card:hover::before {
            opacity: 1 !important;
        }

        /* IMAGEN CON EFECTO ZOOM */
        .product-image {
            transition: all 0.6s ease !important;
            transform-origin: center;
            filter: brightness(0.95) contrast(1.05) saturate(1.1);
            width: 100%;
            height: 200px;
            object-fit: cover;
        }

        .product-card:hover .product-image {
            transform: scale(1.12) !important;
            filter: brightness(1.05) contrast(1.1) saturate(1.2);
        }

        /* PLACEHOLDER */
        .product-placeholder {
            background: linear-gradient(135deg, #f8f9fa, #e9ecef) !important;
            height: 200px;
            display: flex;
            align-items: center;
            justify-content: center;
            transition: all 0.4s ease;
        }

        .product-card:hover .product-placeholder {
            background: linear-gradient(135deg, #e9ecef, #dee2e6) !important;
        }

        .product-placeholder i {
            font-size: 3rem;
            color: #6c757d;
            transition: all 0.3s ease;
        }

        .product-card:hover .product-placeholder i {
            transform: scale(1.2);
            color: #495057;
        }

        /* CONTENIDO */
        .product-card-body {
            position: relative;
            z-index: 2;
            background: transparent;
            transition: all 0.3s ease;
            padding: 1.5rem !important;
        }

        .product-card:hover .product-card-body {
            background: rgba(255, 255, 255, 0.98) !important;
        }

        .product-card-title {
            transition: all 0.3s ease !important;
            font-weight: 700 !important;
            color: #2c3e50 !important;
            font-size: 1.1rem !important;
            margin-bottom: 0.75rem !important;
        }

        .product-card:hover .product-card-title {
            color: #007bff !important;
            transform: translateY(-4px) !important;
        }

        .product-card-price {
            transition: all 0.3s ease !important;
            font-weight: 800 !important;
            color: #28a745 !important;
            font-size: 1.3rem !important;
            margin-bottom: 0.5rem !important;
        }

        .product-card:hover .product-card-price {
            color: #218838 !important;
            transform: scale(1.1) !important;
        }

        /* CARRUSEL - CORREGIDO */
        .carousel {
            position: relative;
            z-index: 1;
            padding: 0 40px;
            /* ESPACIO PARA LAS FLECHAS */
        }

        .carousel-control-prev,
        .carousel-control-next {
            width: 50px;
            height: 50px;
            background: rgba(255, 255, 255, 0.9) !important;
            border-radius: 50%;
            top: 50%;
            transform: translateY(-50%);
            opacity: 0;
            transition: all 0.3s ease;
            box-shadow: 0 4px 15px rgba(0, 0, 0, 0.2);
            border: 2px solid rgba(0, 123, 255, 0.3);
            z-index: 1000 !important;
            /* ALTO z-index PARA FLECHAS */
        }

        .carousel-control-prev {
            left: -10px;
            /* POSICIÓN CORREGIDA */
        }

        .carousel-control-next {
            right: -10px;
            /* POSICIÓN CORREGIDA */
        }

        .carousel:hover .carousel-control-prev,
        .carousel:hover .carousel-control-next {
            opacity: 1 !important;
        }

        .carousel-control-prev:hover,
        .carousel-control-next:hover {
            background: rgba(255, 255, 255, 1) !important;
            transform: translateY(-50%) scale(1.1);
            z-index: 1001 !important;
        }

        .carousel-control-prev-icon,
        .carousel-control-next-icon {
            filter: invert(0.5);
            width: 1.5rem;
            height: 1.5rem;
        }

        /* CATEGORÍAS */
        .categoria-title {
            color: #2c3e50;
            font-weight: 600;
            position: relative;
            padding-left: 20px;
            margin-bottom: 2rem;
            font-size: 1.8rem;
        }

        .categoria-title::before {
            content: '';
            position: absolute;
            left: 0;
            top: 0;
            bottom: 0;
            width: 6px;
            background: linear-gradient(to bottom, #007bff, #6f42c1);
            border-radius: 3px;
        }

        /* RESPONSIVE */
        @media (max-width: 768px) {
            .galeria-container {
                padding: 20px;
                margin-top: 15px;
            }

            .carousel {
                padding: 0 20px;
            }

            .carousel-control-prev,
            .carousel-control-next {
                width: 40px;
                height: 40px;
                opacity: 0.7;
                /* VISIBLES EN MÓVIL */
            }

            .carousel-control-prev {
                left: -5px;
            }

            .carousel-control-next {
                right: -5px;
            }

            .product-card:hover {
                transform: translateY(-8px) scale(1.02) !important;
            }
        }

        @media (max-width: 576px) {
            .carousel {
                padding: 0 10px;
            }

            .carousel-control-prev,
            .carousel-control-next {
                width: 35px;
                height: 35px;
            }
        }
    </style>
</head>

<body>

    <div class="galeria-container">
        <h1 class="text-center mb-5" style="color: #2c3e50; font-weight: 700;">
            <i class="bi bi-images"></i> Galería de Productos
        </h1>

        <?php if (empty($productosPorCategoria)): ?>
            <div class="text-center py-5">
                <i class="bi bi-inbox fs-1 text-muted"></i>
                <h3 class="text-muted">No hay productos disponibles</h3>
            </div>
        <?php endif; ?>

        <?php foreach ($productosPorCategoria as $categoria => $productos): ?>
            <div class="categoria-section mb-5">
                <h2 class="categoria-title"><?= htmlspecialchars($categoria) ?></h2>

                <div id="carousel-<?= preg_replace('/[^a-z0-9]/', '-', strtolower($categoria)) ?>"
                    class="carousel slide" data-bs-ride="carousel">

                    <div class="carousel-inner">
                        <?php
                        $chunks = array_chunk($productos, 4);
                        foreach ($chunks as $index => $chunk):
                        ?>
                            <div class="carousel-item <?= $index === 0 ? 'active' : '' ?>">
                                <div class="row g-4">
                                    <?php foreach ($chunk as $producto):
                                        $imagen_url = getImagePath($producto['imagen']);
                                    ?>
                                        <div class="col-md-3 col-6">
                                            <div class="product-card h-100">
                                                <?php if ($imagen_url): ?>
                                                    <img src="<?= $imagen_url ?>"
                                                        class="product-image card-img-top"
                                                        alt="<?= htmlspecialchars($producto['nombre']) ?>">
                                                <?php else: ?>
                                                    <div class="product-placeholder card-img-top">
                                                        <i class="bi bi-image"></i>
                                                    </div>
                                                <?php endif; ?>

                                                <div class="product-card-body card-body">
                                                    <h5 class="product-card-title card-title"><?= htmlspecialchars($producto['nombre']) ?></h5>
                                                    <p class="card-text text-muted small">
                                                        <?= htmlspecialchars(substr($producto['descripcion'] ?? 'Sin descripción', 0, 80)) ?>...
                                                    </p>
                                                    <div class="d-flex justify-content-between align-items-center">
                                                        <span class="product-card-price">$<?= number_format($producto['precio'], 2) ?></span>
                                                        <small class="text-muted">Stock: <?= $producto['stock'] ?? 0 ?></small>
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
                        </button>
                        <button class="carousel-control-next" type="button"
                            data-bs-target="#carousel-<?= preg_replace('/[^a-z0-9]/', '-', strtolower($categoria)) ?>"
                            data-bs-slide="next">
                            <span class="carousel-control-next-icon"></span>
                        </button>
                    <?php endif; ?>
                </div>
            </div>
        <?php endforeach; ?>
    </div>

    <!-- Bootstrap JS -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>

    <script>
        // Forzar la visibilidad de las flechas en hover
        document.addEventListener('DOMContentLoaded', function() {
            const carousels = document.querySelectorAll('.carousel');

            carousels.forEach(carousel => {
                carousel.addEventListener('mouseenter', function() {
                    const prev = this.querySelector('.carousel-control-prev');
                    const next = this.querySelector('.carousel-control-next');
                    if (prev) prev.style.opacity = '1';
                    if (next) next.style.opacity = '1';
                });

                carousel.addEventListener('mouseleave', function() {
                    const prev = this.querySelector('.carousel-control-prev');
                    const next = this.querySelector('.carousel-control-next');
                    if (prev) prev.style.opacity = '0';
                    if (next) next.style.opacity = '0';
                });
            });
        });
    </script>

</body>

</html>