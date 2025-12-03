<?php
// modules/clientes/guardar_cliente.php
require_once '../../includes/config.php';
require_once 'access_check.php';

// Solo aceptar peticiones POST
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    json_response(false, 'Método no permitido');
}

try {
    // Validar y sanitizar datos
    $nombre = isset($_POST['nombre']) ? trim($_POST['nombre']) : '';
    $apellido = isset($_POST['apellido']) ? trim($_POST['apellido']) : '';
    $dni = isset($_POST['dni']) ? trim($_POST['dni']) : '';
    $contacto = isset($_POST['contacto']) ? trim($_POST['contacto']) : '';

    // Validaciones
    if (empty($nombre) || empty($apellido) || empty($dni) || empty($contacto)) {
        json_response(false, 'Todos los campos son obligatorios');
    }

    if (!preg_match('/^[0-9]{7,8}$/', $dni)) {
        json_response(false, 'El DNI debe tener 7 u 8 dígitos');
    }

    // Verificar si el DNI ya existe
    $stmt = $pdo->prepare("SELECT id_cliente FROM clientes WHERE dni = ?");
    $stmt->execute([$dni]);
    if ($stmt->fetch()) {
        json_response(false, 'Ya existe un cliente con ese DNI');
    }

    // Insertar el cliente
    $stmt = $pdo->prepare("INSERT INTO clientes (nombre, apellido, dni, contacto) VALUES (?, ?, ?, ?)");
    $stmt->execute([$nombre, $apellido, $dni, $contacto]);

    json_response(true, 'Cliente guardado correctamente', ['id' => $pdo->lastInsertId()]);
} catch (PDOException $e) {
    error_log("Error al guardar cliente: " . $e->getMessage());
    json_response(false, 'Error al guardar el cliente. Por favor, intente nuevamente.');
}
