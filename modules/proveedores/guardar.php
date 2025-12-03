<?php
// modules/proveedores/guardar.php
require_once '../../includes/config.php';
require_once 'access_check.php';

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    json_response(false, 'Método no permitido');
}

try {
    // Validar y sanitizar datos
    $nombre = isset($_POST['nombre']) ? trim($_POST['nombre']) : '';
    $contacto = isset($_POST['contacto']) ? trim($_POST['contacto']) : '';
    $situacion_fiscal = isset($_POST['situacion_fiscal']) ? trim($_POST['situacion_fiscal']) : '';
    $id_localidad = isset($_POST['localidad']) ? intval($_POST['localidad']) : 0;
    $pais = isset($_POST['pais']) ? trim($_POST['pais']) : 'Argentina';

    // Validaciones
    if (empty($nombre) || empty($contacto) || empty($situacion_fiscal)) {
        json_response(false, 'Todos los campos obligatorios deben completarse');
    }

    if ($id_localidad <= 0) {
        json_response(false, 'Debe seleccionar una localidad válida');
    }

    $situaciones_validas = ['Responsable Inscripto', 'Monotributista', 'Exento', 'Consumidor Final'];
    if (!in_array($situacion_fiscal, $situaciones_validas)) {
        json_response(false, 'Situación fiscal inválida');
    }

    // Verificar que la localidad existe
    $stmt = $pdo->prepare("SELECT id_localidad FROM localidades WHERE id_localidad = ?");
    $stmt->execute([$id_localidad]);
    if (!$stmt->fetch()) {
        json_response(false, 'La localidad seleccionada no existe');
    }

    // Insertar proveedor
    $stmt = $pdo->prepare("INSERT INTO proveedores (nombre, contacto, situacion_fiscal, id_localidad, pais) 
                          VALUES (?, ?, ?, ?, ?)");
    $stmt->execute([$nombre, $contacto, $situacion_fiscal, $id_localidad, $pais]);

    json_response(true, 'Proveedor guardado correctamente', ['id' => $pdo->lastInsertId()]);
} catch (PDOException $e) {
    error_log("Error al guardar proveedor: " . $e->getMessage());
    json_response(false, 'Error al guardar el proveedor. Por favor, intente nuevamente.');
}
