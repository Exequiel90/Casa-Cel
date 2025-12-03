<?php
// modules/proveedores/actualizar.php
require_once '../../includes/config.php';
require_once 'access_check.php';

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    json_response(false, 'Método no permitido');
}

try {
    // Validar y sanitizar datos
    $id = isset($_POST['id']) ? intval($_POST['id']) : 0;
    $nombre = isset($_POST['nombre']) ? trim($_POST['nombre']) : '';
    $contacto = isset($_POST['contacto']) ? trim($_POST['contacto']) : '';
    $situacion_fiscal = isset($_POST['situacion_fiscal']) ? trim($_POST['situacion_fiscal']) : '';
    $id_localidad = isset($_POST['localidad']) ? intval($_POST['localidad']) : 0;
    $pais = isset($_POST['pais']) ? trim($_POST['pais']) : 'Argentina';

    // Validaciones
    if ($id <= 0) {
        json_response(false, 'ID de proveedor inválido');
    }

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

    // Verificar que el proveedor existe
    $stmt = $pdo->prepare("SELECT id_proveedor FROM proveedores WHERE id_proveedor = ?");
    $stmt->execute([$id]);
    if (!$stmt->fetch()) {
        json_response(false, 'Proveedor no encontrado');
    }

    // Actualizar proveedor
    $stmt = $pdo->prepare("UPDATE proveedores 
                          SET nombre = ?, contacto = ?, situacion_fiscal = ?, id_localidad = ?, pais = ?
                          WHERE id_proveedor = ?");
    $stmt->execute([$nombre, $contacto, $situacion_fiscal, $id_localidad, $pais, $id]);

    json_response(true, 'Proveedor actualizado correctamente');
} catch (PDOException $e) {
    error_log("Error al actualizar proveedor: " . $e->getMessage());
    json_response(false, 'Error al actualizar el proveedor. Por favor, intente nuevamente.');
}
