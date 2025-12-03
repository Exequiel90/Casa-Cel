<?php
// modules/proveedores/obtener.php
require_once '../../includes/config.php';
require_once 'access_check.php';

$id = isset($_GET['id']) ? intval($_GET['id']) : 0;

if ($id <= 0) {
    json_response(false, 'ID de proveedor inválido');
}

try {
    $stmt = $pdo->prepare("SELECT * FROM proveedores WHERE id_proveedor = ?");
    $stmt->execute([$id]);
    $proveedor = $stmt->fetch();

    if ($proveedor) {
        echo json_encode($proveedor, JSON_UNESCAPED_UNICODE);
    } else {
        json_response(false, 'Proveedor no encontrado');
    }
} catch (PDOException $e) {
    error_log("Error al obtener proveedor: " . $e->getMessage());
    json_response(false, 'Error al obtener los datos del proveedor');
}
