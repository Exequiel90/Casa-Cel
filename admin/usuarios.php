<?php
require_once '../includes/config.php';
requireAuth();
requireAdmin();

// Obtener todos los usuarios
$stmt = $pdo->query("
    SELECT u.*, r.nombre as rol_nombre 
    FROM usuarios u 
    INNER JOIN roles r ON u.id_rol = r.id_rol 
    ORDER BY u.fecha_creacion DESC
");
$usuarios = $stmt->fetchAll();

// Procesar reset de contraseña
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['reset_password'])) {
    $id_usuario = $_POST['id_usuario'];
    $nueva_password = $_POST['nueva_password'] ?? 'temp123';

    $nueva_password_hash = password_hash($nueva_password, PASSWORD_DEFAULT);
    $stmt = $pdo->prepare("UPDATE usuarios SET password = ? WHERE id_usuario = ?");

    if ($stmt->execute([$nueva_password_hash, $id_usuario])) {
        $_SESSION['mensaje'] = "Contraseña reseteada correctamente. Nueva contraseña: " . $nueva_password;
        $_SESSION['tipo_mensaje'] = 'success';
        header('Location: usuarios.php');
        exit;
    } else {
        $error = "Error al resetear la contraseña";
    }
}
?>
<!DOCTYPE html>
<html lang="es">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Gestión de Usuarios - Casa Cel</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>

<body>
    <?php include '../includes/header.php'; ?>

    <div class="container mt-4">
        <h2>Gestión de Usuarios</h2>

        <div class="card">
            <div class="card-header">
                <h5 class="mb-0">Lista de Usuarios</h5>
            </div>
            <div class="card-body">
                <div class="table-responsive">
                    <table class="table table-striped">
                        <thead>
                            <tr>
                                <th>ID</th>
                                <th>Email</th>
                                <th>Rol</th>
                                <th>Estado</th>
                                <th>Último Login</th>
                                <th>Acciones</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach ($usuarios as $usuario): ?>
                                <tr>
                                    <td><?php echo $usuario['id_usuario']; ?></td>
                                    <td><?php echo $usuario['email']; ?></td>
                                    <td>
                                        <span class="badge bg-<?php
                                                                switch ($usuario['rol_nombre']) {
                                                                    case 'admin':
                                                                        echo 'danger';
                                                                        break;
                                                                    case 'vendedor':
                                                                        echo 'warning';
                                                                        break;
                                                                    case 'cliente':
                                                                        echo 'info';
                                                                        break;
                                                                    default:
                                                                        echo 'secondary';
                                                                }
                                                                ?>">
                                            <?php echo $usuario['rol_nombre']; ?>
                                        </span>
                                    </td>
                                    <td>
                                        <span class="badge bg-<?php echo $usuario['activo'] ? 'success' : 'secondary'; ?>">
                                            <?php echo $usuario['activo'] ? 'Activo' : 'Inactivo'; ?>
                                        </span>
                                    </td>
                                    <td><?php echo $usuario['ultimo_login'] ? date('d/m/Y H:i', strtotime($usuario['ultimo_login'])) : 'Nunca'; ?></td>
                                    <td>
                                        <button type="button" class="btn btn-sm btn-outline-primary"
                                            data-bs-toggle="modal"
                                            data-bs-target="#resetModal"
                                            data-userid="<?php echo $usuario['id_usuario']; ?>"
                                            data-email="<?php echo $usuario['email']; ?>">
                                            Resetear Password
                                        </button>
                                    </td>
                                </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>

    <!-- Modal para Resetear Password -->
    <div class="modal fade" id="resetModal" tabindex="-1">
        <div class="modal-dialog">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title">Resetear Contraseña</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <form method="POST">
                    <div class="modal-body">
                        <input type="hidden" name="id_usuario" id="reset_user_id">
                        <p>Estás por resetear la contraseña de: <strong id="reset_user_email"></strong></p>

                        <div class="mb-3">
                            <label for="nueva_password" class="form-label">Nueva Contraseña</label>
                            <input type="text" class="form-control" id="nueva_password" name="nueva_password" value="<?php echo bin2hex(random_bytes(4)); ?>">
                            <div class="form-text">La contraseña se generará automáticamente, pero puedes modificarla.</div>
                        </div>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancelar</button>
                        <button type="submit" name="reset_password" class="btn btn-primary">Resetear Contraseña</button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <?php include '../includes/footer.php'; ?>

    <script>
        // JavaScript para el modal
        var resetModal = document.getElementById('resetModal');
        resetModal.addEventListener('show.bs.modal', function(event) {
            var button = event.relatedTarget;
            var userId = button.getAttribute('data-userid');
            var userEmail = button.getAttribute('data-email');

            document.getElementById('reset_user_id').value = userId;
            document.getElementById('reset_user_email').textContent = userEmail;

            // Generar contraseña aleatoria
            var randomPassword = Math.random().toString(36).slice(-8);
            document.getElementById('nueva_password').value = randomPassword;
        });
    </script>
</body>

</html>