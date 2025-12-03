<?php
// modules/clientes/actualizar_cliente.php
require_once '../../includes/config.php';
require_once 'access_check.php';

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    json_response(false, 'Método no permitido');
}

try {
    // Validar y sanitizar datos
    $id = isset($_POST['id']) ? intval($_POST['id']) : 0;
    $nombre = isset($_POST['nombre']) ? trim($_POST['nombre']) : '';
    $apellido = isset($_POST['apellido']) ? trim($_POST['apellido']) : '';
    $dni = isset($_POST['dni']) ? trim($_POST['dni']) : '';
    $contacto = isset($_POST['contacto']) ? trim($_POST['contacto']) : '';

    // Validaciones
    if ($id <= 0) {
        json_response(false, 'ID de cliente inválido');
    }

    if (empty($nombre) || empty($apellido) || empty($dni) || empty($contacto)) {
        json_response(false, 'Todos los campos son obligatorios');
    }

    if (!preg_match('/^[0-9]{7,8}$/', $dni)) {
        json_response(false, 'El DNI debe tener 7 u 8 dígitos');
    }

    // Verificar si el DNI ya existe en otro cliente
    $stmt = $pdo->prepare("SELECT id_cliente FROM clientes WHERE dni = ? AND id_cliente != ?");
    $stmt->execute([$dni, $id]);
    if ($stmt->fetch()) {
        json_response(false, 'Ya existe otro cliente con ese DNI');
    }

    // Actualizar el cliente
    $stmt = $pdo->prepare("UPDATE clientes SET nombre = ?, apellido = ?, dni = ?, contacto = ? WHERE id_cliente = ?");
    $stmt->execute([$nombre, $apellido, $dni, $contacto, $id]);

    if ($stmt->rowCount() === 0) {
        // Verificar si el cliente existe
        $stmt = $pdo->prepare("SELECT id_cliente FROM clientes WHERE id_cliente = ?");
        $stmt->execute([$id]);
        if (!$stmt->fetch()) {
            json_response(false, 'Cliente no encontrado');
        }
        // Si existe pero no se actualizó, es porque no hubo cambios
        json_response(true, 'No se realizaron cambios');
    }

    json_response(true, 'Cliente actualizado correctamente');
} catch (PDOException $e) {
    error_log("Error al actualizar cliente: " . $e->getMessage());
    json_response(false, 'Error al actualizar el cliente. Por favor, intente nuevamente.');
}
