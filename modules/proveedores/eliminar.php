<?php
// modules/proveedores/eliminar.php
require_once '../../includes/config.php';
require_once 'access_check.php';

if ($_SERVER['REQUEST_METHOD'] !== 'DELETE') {
    json_response(false, 'Método no permitido');
}

$id = isset($_GET['id']) ? intval($_GET['id']) : 0;

if ($id <= 0) {
    json_response(false, 'ID de proveedor inválido');
}

try {
    // Verificar si el proveedor tiene productos asociados
    $stmt = $pdo->prepare("SELECT COUNT(*) as total FROM productos WHERE id_proveedor = ?");
    $stmt->execute([$id]);
    $resultado = $stmt->fetch();

    if ($resultado['total'] > 0) {
        json_response(false, 'No se puede eliminar el proveedor porque tiene productos asociados');
    }

    // Verificar si el proveedor tiene compras asociadas
    $stmt = $pdo->prepare("SELECT COUNT(*) as total FROM compras WHERE id_proveedor = ?");
    $stmt->execute([$id]);
    $resultado = $stmt->fetch();

    if ($resultado['total'] > 0) {
        json_response(false, 'No se puede eliminar el proveedor porque tiene compras asociadas');
    }

    // Eliminar el proveedor
    $stmt = $pdo->prepare("DELETE FROM proveedores WHERE id_proveedor = ?");
    $stmt->execute([$id]);

    if ($stmt->rowCount() > 0) {
        json_response(true, 'Proveedor eliminado correctamente');
    } else {
        json_response(false, 'Proveedor no encontrado');
    }
} catch (PDOException $e) {
    error_log("Error al eliminar proveedor: " . $e->getMessage());

    if ($e->getCode() == '23000') {
        json_response(false, 'No se puede eliminar el proveedor porque tiene registros asociados');
    }

    json_response(false, 'Error al eliminar el proveedor. Por favor, intente nuevamente.');
}
