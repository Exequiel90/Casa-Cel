<?php
require_once 'includes/config.php';
requireAuth();

$error = '';
$success = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $password_actual = $_POST['password_actual'] ?? '';
    $nueva_password = $_POST['nueva_password'] ?? '';
    $confirmar_password = $_POST['confirmar_password'] ?? '';

    // Validaciones
    if (empty($password_actual) || empty($nueva_password) || empty($confirmar_password)) {
        $error = "Todos los campos son obligatorios";
    } elseif ($nueva_password !== $confirmar_password) {
        $error = "Las nuevas contraseñas no coinciden";
    } elseif (strlen($nueva_password) < 6) {
        $error = "La nueva contraseña debe tener al menos 6 caracteres";
    } else {
        // Verificar contraseña actual
        $stmt = $pdo->prepare("SELECT password FROM usuarios WHERE id_usuario = ?");
        $stmt->execute([$auth->usuario()['id']]);
        $usuario = $stmt->fetch();

        if ($usuario && password_verify($password_actual, $usuario['password'])) {
            // Actualizar contraseña
            $nueva_password_hash = password_hash($nueva_password, PASSWORD_DEFAULT);
            $stmt = $pdo->prepare("UPDATE usuarios SET password = ? WHERE id_usuario = ?");

            if ($stmt->execute([$nueva_password_hash, $auth->usuario()['id']])) {
                $success = "Contraseña actualizada correctamente";

                // Enviar email de notificación (opcional)
                // $this->enviarNotificacionPassword($auth->usuario()['email']);
            } else {
                $error = "Error al actualizar la contraseña";
            }
        } else {
            $error = "La contraseña actual es incorrecta";
        }
    }
}
?>
<!DOCTYPE html>
<html lang="es">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Cambiar Contraseña - Casa Cel</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>

<body>
    <?php include 'includes/header.php'; ?>

    <div class="container mt-4">
        <div class="row justify-content-center">
            <div class="col-md-6">
                <div class="card">
                    <div class="card-header">
                        <h4 class="mb-0">Cambiar Contraseña</h4>
                    </div>
                    <div class="card-body">
                        <?php if ($error): ?>
                            <div class="alert alert-danger"><?php echo $error; ?></div>
                        <?php endif; ?>

                        <?php if ($success): ?>
                            <div class="alert alert-success"><?php echo $success; ?></div>
                            <div class="text-center">
                                <a href="index.php" class="btn btn-primary">Volver al Inicio</a>
                            </div>
                        <?php else: ?>

                            <form method="POST">
                                <div class="mb-3">
                                    <label for="password_actual" class="form-label">Contraseña Actual</label>
                                    <input type="password" class="form-control" id="password_actual" name="password_actual" required>
                                </div>

                                <div class="mb-3">
                                    <label for="nueva_password" class="form-label">Nueva Contraseña</label>
                                    <input type="password" class="form-control" id="nueva_password" name="nueva_password" required>
                                    <div class="form-text">Mínimo 6 caracteres</div>
                                </div>

                                <div class="mb-3">
                                    <label for="confirmar_password" class="form-label">Confirmar Nueva Contraseña</label>
                                    <input type="password" class="form-control" id="confirmar_password" name="confirmar_password" required>
                                </div>

                                <button type="submit" class="btn btn-primary w-100">Cambiar Contraseña</button>
                            </form>

                        <?php endif; ?>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <?php include 'includes/footer.php'; ?>
</body>

</html>