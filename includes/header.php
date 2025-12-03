<?php
// includes/header.php - Versión inteligente con detección de ruta
if (!isset($auth)) {
    require_once 'config.php';
}

// Determinar la ruta base según desde dónde se incluye
function getBasePath()
{
    $currentScript = $_SERVER['SCRIPT_NAME'];

    if (strpos($currentScript, '/admin/') !== false) {
        return '../';
    } elseif (strpos($currentScript, '/modules/') !== false) {
        return '../../';
    } elseif (strpos($currentScript, '/includes/') !== false) {
        return '../';
    } else {
        return './';
    }
}

$basePath = getBasePath();
?>
<!DOCTYPE html>
<html lang="es">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Sistema de Gestión - Casa Cel</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.0/font/bootstrap-icons.css">
    <link rel="stylesheet" href="<?php echo $basePath; ?>css/styles.css">
</head>

<body>
    <nav class="navbar navbar-expand-lg navbar-dark bg-primary">
        <div class="container-fluid">
            <a class="navbar-brand" href="<?php echo $basePath; ?>index.php">
                <i class="bi bi-phone"></i> Casa Cel
            </a>
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
                <span class="navbar-toggler-icon"></span>
            </button>
            <div class="collapse navbar-collapse" id="navbarNav">
                <ul class="navbar-nav me-auto">
                    <?php if ($auth->check()): ?>
                        <?php if ($auth->esAdmin() || $auth->esVendedor()): ?>
                            <li class="nav-item">
                                <a class="nav-link" href="<?php echo $basePath; ?>modules/clientes/clientes.php">
                                    <i class="bi bi-people"></i> Clientes
                                </a>
                            </li>
                            <li class="nav-item">
                                <a class="nav-link" href="<?php echo $basePath; ?>modules/productos/index.php">
                                    <i class="bi bi-box"></i> Productos
                                </a>
                            </li>
                            <li class="nav-item">
                                <a class="nav-link" href="<?php echo $basePath; ?>modules/ventas/index.php">
                                    <i class="bi bi-cart"></i> Ventas
                                </a>
                            </li>
                        <?php endif; ?>

                        <?php if ($auth->esAdmin()): ?>
                            <li class="nav-item">
                                <a class="nav-link" href="<?php echo $basePath; ?>admin/usuarios.php">
                                    <i class="bi bi-people"></i> Usuarios
                                </a>
                            </li>
                            <li class="nav-item">
                                <a class="nav-link" href="<?php echo $basePath; ?>modules/proveedores/index.php">
                                    <i class="bi bi-truck"></i> Proveedores
                                </a>
                            </li>
                            <li class="nav-item">
                                <a class="nav-link" href="<?php echo $basePath; ?>modules/compras/index.php">
                                    <i class="bi bi-bag"></i> Compras
                                </a>
                            </li>
                        <?php endif; ?>
                    <?php endif; ?>
                </ul>

                <ul class="navbar-nav">
                    <?php if ($auth->check()): ?>
                        <li class="nav-item dropdown">
                            <a class="nav-link dropdown-toggle" href="#" data-bs-toggle="dropdown">
                                <i class="bi bi-person-circle"></i>
                                <?php echo $auth->usuario()['email']; ?>
                                <small class="badge bg-light text-dark ms-1"><?php echo $auth->usuario()['rol']; ?></small>
                            </a>
                            <ul class="dropdown-menu">
                                <li><a class="dropdown-item" href="<?php echo $basePath; ?>cambiar_password.php">
                                        <i class="bi bi-key"></i> Cambiar Contraseña
                                    </a></li>
                                <li><a class="dropdown-item" href="<?php echo $basePath; ?>logout.php">
                                        <i class="bi bi-box-arrow-right"></i> Cerrar Sesión
                                    </a></li>
                            </ul>
                        </li>
                    <?php else: ?>
                        <li class="nav-item">
                            <a class="nav-link" href="<?php echo $basePath; ?>login.php">
                                <i class="bi bi-box-arrow-in-right"></i> Ingresar
                            </a>
                        </li>
                    <?php endif; ?>
                </ul>
            </div>
        </div>
    </nav>
    <div class="container mt-4">
        <?php if (isset($_SESSION['mensaje'])): ?>
            <div class="alert alert-<?php echo $_SESSION['tipo_mensaje'] ?? 'info'; ?> alert-dismissible fade show">
                <?php
                echo $_SESSION['mensaje'];
                unset($_SESSION['mensaje']);
                unset($_SESSION['tipo_mensaje']);
                ?>
                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
            </div>
        <?php endif; ?>