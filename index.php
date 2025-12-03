<?php
require_once 'includes/config.php';
?>
<!DOCTYPE html>
<html lang="es">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Casa Cel - Venta de Celulares y Accesorios</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.0/font/bootstrap-icons.css">
    <style>
        .hero-section {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            color: white;
            padding: 100px 0;
        }

        .feature-icon {
            width: 60px;
            height: 60px;
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            margin: 0 auto 20px;
        }

        .product-card {
            transition: transform 0.3s ease;
        }

        .product-card:hover {
            transform: translateY(-5px);
        }

        .newsletter-form {
            background: #f8f9fa;
            border-radius: 15px;
        }

        .brand-logo {
            font-size: 2.5rem;
            font-weight: bold;
        }
    </style>
</head>

<body>
    <!-- Navigation -->
    <nav class="navbar navbar-expand-lg navbar-light bg-white shadow-sm">
        <div class="container">
            <a class="navbar-brand brand-logo text-primary" href="index.php">
                <i class="bi bi-phone"></i> Casa Cel
            </a>
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
                <span class="navbar-toggler-icon"></span>
            </button>
            <div class="collapse navbar-collapse" id="navbarNav">
                <ul class="navbar-nav me-auto">
                    <li class="nav-item">
                        <a class="nav-link" href="#inicio">Inicio</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="#productos">Productos</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="#nosotros">Nosotros</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="#contacto">Contacto</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="galeria.php">
                            <i class="bi bi-images"></i> Galería
                        </a>
                    </li>
                    <div class="login-container">
                        <div class="text-center mb-4">
                            <a href="index.php" class="text-decoration-none">
                                <div class="brand-logo text-primary mb-3">
                                    <i class="bi bi-phone-fill" style="font-size: 3rem;"></i>
                                </div>
                                <h2 class="text-primary">Casa Cel</h2>
                            </a>
                            <p class="text-muted">Sistema de Gestión</p>
                        </div>

                        <!-- Resto del formulario de login -->
                    </div>
                </ul>
                <div class="navbar-nav">
                    <a class="nav-link" href="login.php">
                        <i class="bi bi-box-arrow-in-right"></i> Acceso Staff
                    </a>
                </div>
            </div>
        </div>
    </nav>

    <!-- Hero Section -->
    <section id="inicio" class="hero-section text-center">
        <div class="container">
            <h1 class="display-4 fw-bold mb-4">Tecnología a Tu Alcance</h1>
            <p class="lead mb-4">Encuentra los mejores celulares y accesorios con precios increíbles</p>
            <div class="row justify-content-center">
                <div class="col-md-8">
                    <div class="input-group input-group-lg">
                        <input type="text" class="form-control" placeholder="¿Qué estás buscando?">
                        <button class="btn btn-light" type="button">
                            <i class="bi bi-search"></i> Buscar
                        </button>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Features Section -->
    <section class="py-5">
        <div class="container">
            <div class="row text-center">
                <div class="col-md-4 mb-4">
                    <div class="feature-icon">
                        <i class="bi bi-truck text-white fs-4"></i>
                    </div>
                    <h5>Envío Gratis</h5>
                    <p class="text-muted">En compras mayores a $50.000</p>
                </div>
                <div class="col-md-4 mb-4">
                    <div class="feature-icon">
                        <i class="bi bi-shield-check text-white fs-4"></i>
                    </div>
                    <h5>Garantía</h5>
                    <p class="text-muted">12 meses en todos nuestros productos</p>
                </div>
                <div class="col-md-4 mb-4">
                    <div class="feature-icon">
                        <i class="bi bi-headset text-white fs-4"></i>
                    </div>
                    <h5>Soporte 24/7</h5>
                    <p class="text-muted">Estamos aquí para ayudarte</p>
                </div>
            </div>
        </div>
    </section>

    <!-- Productos Destacados -->
    <section id="productos" class="py-5 bg-light">
        <div class="container">
            <div class="text-center mb-5">
                <h2 class="fw-bold">Productos Destacados</h2>
                <p class="text-muted">Lo más vendido esta semana</p>
            </div>
            <div class="row">
                <?php
                $productos_destacados = $pdo->query("
                    SELECT * FROM productos 
                    WHERE activo = 1 
                    ORDER BY RAND() 
                    LIMIT 6
                ")->fetchAll();
                ?>
                <?php foreach ($productos_destacados as $producto): ?>
                    <div class="col-md-4 mb-4">
                        <div class="card product-card h-100 shadow-sm">
                            <?php if (!empty($producto['imagen'])): ?>
                                <img src="uploads/<?php echo $producto['imagen']; ?>"
                                    class="card-img-top"
                                    alt="<?php echo htmlspecialchars($producto['nombre']); ?>"
                                    style="height: 250px; object-fit: cover;">
                            <?php else: ?>
                                <div class="card-img-top bg-secondary d-flex align-items-center justify-content-center"
                                    style="height: 250px;">
                                    <i class="bi bi-phone text-white" style="font-size: 3rem;"></i>
                                </div>
                            <?php endif; ?>
                            <div class="card-body d-flex flex-column">
                                <h5 class="card-title"><?php echo htmlspecialchars($producto['nombre']); ?></h5>
                                <p class="card-text text-muted flex-grow-1">
                                    <?php echo strlen($producto['descripcion']) > 80 ?
                                        substr($producto['descripcion'], 0, 80) . '...' :
                                        $producto['descripcion']; ?>
                                </p>
                                <div class="mt-auto">
                                    <div class="d-flex justify-content-between align-items-center">
                                        <span class="h5 text-primary mb-0">
                                            $<?php echo number_format($producto['precio'], 0, ',', '.'); ?>
                                        </span>
                                        <span class="badge bg-<?php echo $producto['stock'] > 0 ? 'success' : 'danger'; ?>">
                                            <?php echo $producto['stock'] > 0 ? 'Disponible' : 'Agotado'; ?>
                                        </span>
                                    </div>
                                    <button class="btn btn-primary w-100 mt-2">
                                        <i class="bi bi-cart-plus"></i> Ver Detalles
                                    </button>
                                </div>
                            </div>
                        </div>
                    </div>
                <?php endforeach; ?>
            </div>
            <div class="text-center mt-4">
                <a href="catalogo.php" class="btn btn-outline-primary">Ver Catálogo Completo</a>
            </div>
        </div>
    </section>

    <!-- Newsletter Section -->
    <section class="py-5">
        <div class="container">
            <div class="row justify-content-center">
                <div class="col-md-8">
                    <div class="newsletter-form p-5 text-center">
                        <h3 class="fw-bold mb-3">¡No Te Pierdas Nuestras Ofertas!</h3>
                        <p class="text-muted mb-4">Suscríbete y recibe promociones exclusivas en tu email</p>
                        <form class="row g-3 justify-content-center">
                            <div class="col-md-6">
                                <input type="email" class="form-control form-control-lg"
                                    placeholder="tu@email.com" required>
                            </div>
                            <div class="col-md-auto">
                                <button type="submit" class="btn btn-primary btn-lg">
                                    Suscribirme
                                </button>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Sobre Nosotros -->
    <section id="nosotros" class="py-5 bg-dark text-white">
        <div class="container">
            <div class="row align-items-center">
                <div class="col-md-6">
                    <h2 class="fw-bold mb-4">Sobre Casa Cel</h2>
                    <p class="lead">Más de 10 años brindando la mejor tecnología a nuestros clientes.</p>
                    <p>Somos una empresa comprometida con la calidad y la satisfacción del cliente. Ofrecemos los últimos modelos de celulares y accesorios con garantía oficial.</p>
                    <div class="row mt-4">
                        <div class="col-6">
                            <h4 class="text-warning">5000+</h4>
                            <p>Clientes Satisfechos</p>
                        </div>
                        <div class="col-6">
                            <h4 class="text-warning">10+</h4>
                            <p>Años de Experiencia</p>
                        </div>
                    </div>
                </div>
                <div class="col-md-6">
                    <img src="https://images.unsplash.com/photo-1556656793-08538906a9f8?ixlib=rb-4.0.3&auto=format&fit=crop&w=600&q=80"
                        alt="Nuestra tienda" class="img-fluid rounded shadow">
                </div>
            </div>
        </div>
    </section>

    <!-- Contacto -->
    <section id="contacto" class="py-5">
        <div class="container">
            <div class="text-center mb-5">
                <h2 class="fw-bold">Contáctanos</h2>
                <p class="text-muted">¿Tienes alguna pregunta? Estamos aquí para ayudarte</p>
            </div>
            <div class="row">
                <div class="col-md-8 mx-auto">
                    <div class="row">
                        <div class="col-md-4 text-center mb-4">
                            <i class="bi bi-geo-alt fs-1 text-primary"></i>
                            <h5>Dirección</h5>
                            <p class="text-muted">Av. Principal 123, Salta</p>
                        </div>
                        <div class="col-md-4 text-center mb-4">
                            <i class="bi bi-telephone fs-1 text-primary"></i>
                            <h5>Teléfono</h5>
                            <p class="text-muted">+54 387 123-4567</p>
                        </div>
                        <div class="col-md-4 text-center mb-4">
                            <i class="bi bi-envelope fs-1 text-primary"></i>
                            <h5>Email</h5>
                            <p class="text-muted">info@casacel.com</p>
                        </div>
                    </div>
                    <form class="mt-4">
                        <div class="row">
                            <div class="col-md-6 mb-3">
                                <input type="text" class="form-control" placeholder="Nombre" required>
                            </div>
                            <div class="col-md-6 mb-3">
                                <input type="email" class="form-control" placeholder="Email" required>
                            </div>
                        </div>
                        <div class="mb-3">
                            <input type="text" class="form-control" placeholder="Asunto" required>
                        </div>
                        <div class="mb-3">
                            <textarea class="form-control" rows="5" placeholder="Mensaje" required></textarea>
                        </div>
                        <button type="submit" class="btn btn-primary btn-lg">Enviar Mensaje</button>
                    </form>
                </div>
            </div>
        </div>
    </section>

    <!-- Footer -->
    <footer class="bg-dark text-white py-4">
        <div class="container">
            <div class="row">
                <div class="col-md-6">
                    <h5><i class="bi bi-phone"></i> Casa Cel</h5>
                    <p class="mb-0">Tu tienda de confianza para celulares y accesorios.</p>
                </div>
                <div class="col-md-6 text-end">
                    <div class="h5">
                        <a href="#" class="text-white me-3"><i class="bi bi-facebook"></i></a>
                        <a href="#" class="text-white me-3"><i class="bi bi-instagram"></i></a>
                        <a href="#" class="text-white"><i class="bi bi-whatsapp"></i></a>
                    </div>
                </div>
            </div>
            <hr class="my-3">
            <div class="text-center">
                <small>&copy; 2024 Casa Cel. Todos los derechos reservados.</small>
            </div>
        </div>
    </footer>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>

</html>