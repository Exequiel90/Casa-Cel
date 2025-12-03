<?php
// modules/clientes/obtener_cliente.php
require_once '../../includes/config.php';
require_once 'access_check.php';

$id = isset($_GET['id']) ? intval($_GET['id']) : 0;

if ($id <= 0) {
    json_response(false, 'ID de cliente inválido');
}

try {
    $stmt = $pdo->prepare("SELECT * FROM clientes WHERE id_cliente = ?");
    $stmt->execute([$id]);
    $cliente = $stmt->fetch();

    if ($cliente) {
        // Retornar directamente el cliente (json_encode ya está en json_response)
        echo json_encode($cliente, JSON_UNESCAPED_UNICODE);
    } else {
        json_response(false, 'Cliente no encontrado');
    }
} catch (PDOException $e) {
    error_log("Error al obtener cliente: " . $e->getMessage());
    json_response(false, 'Error al obtener los datos del cliente');
}
