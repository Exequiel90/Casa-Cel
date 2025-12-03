<?php
// modules/clientes/eliminar_cliente.php
require_once '../../includes/config.php';
require_once 'access_check.php';

if ($_SERVER['REQUEST_METHOD'] !== 'DELETE') {
    json_response(false, 'Método no permitido');
}

// Obtener el ID del query string
$id = isset($_GET['id']) ? intval($_GET['id']) : 0;

if ($id <= 0) {
    json_response(false, 'ID de cliente inválido');
}

try {
    // Verificar si el cliente tiene ventas asociadas
    $stmt = $pdo->prepare("SELECT COUNT(*) as total FROM ventas WHERE id_cliente = ?");
    $stmt->execute([$id]);
    $resultado = $stmt->fetch();

    if ($resultado['total'] > 0) {
        json_response(false, 'No se puede eliminar el cliente porque tiene ventas asociadas');
    }

    // Eliminar el cliente
    $stmt = $pdo->prepare("DELETE FROM clientes WHERE id_cliente = ?");
    $stmt->execute([$id]);

    if ($stmt->rowCount() > 0) {
        json_response(true, 'Cliente eliminado correctamente');
    } else {
        json_response(false, 'Cliente no encontrado');
    }
} catch (PDOException $e) {
    error_log("Error al eliminar cliente: " . $e->getMessage());

    // Verificar si es un error de llave foránea
    if ($e->getCode() == '23000') {
        json_response(false, 'No se puede eliminar el cliente porque tiene registros asociados');
    }

    json_response(false, 'Error al eliminar el cliente. Por favor, intente nuevamente.');
}
