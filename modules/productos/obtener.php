<?php
// modules/productos/obtener.php
require_once '../../includes/config.php';
require_once 'access_check.php';

$id = isset($_GET['id']) ? intval($_GET['id']) : 0;

if ($id <= 0) {
    json_response(false, 'ID de producto inválido');
}

try {
    // Obtener el producto con sus relaciones
    $stmt = $pdo->prepare("SELECT p.*, c.nombre as categoria, pr.nombre as proveedor 
                          FROM productos p
                          LEFT JOIN categorias c ON p.id_categoria = c.id_categoria
                          LEFT JOIN proveedores pr ON p.id_proveedor = pr.id_proveedor
                          WHERE p.id_producto = ?");
    $stmt->execute([$id]);
    $producto = $stmt->fetch();

    if ($producto) {
        // Agregar la URL completa de la imagen si existe
        if (!empty($producto['imagen'])) {
            $producto['imagen_url'] = BASE_URL . '/img/' . $producto['imagen'];
        } else {
            $producto['imagen_url'] = '';
        }

        echo json_encode($producto, JSON_UNESCAPED_UNICODE);
    } else {
        json_response(false, 'Producto no encontrado');
    }
} catch (PDOException $e) {
    error_log("Error al obtener producto: " . $e->getMessage());
    json_response(false, 'Error al obtener los datos del producto');
}
