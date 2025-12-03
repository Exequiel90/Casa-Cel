<?php
require_once '../../../includes/config.php';
require_once 'access_check.php';

header('Content-Type: application/json');

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    echo json_encode(['success' => false, 'message' => 'Método no permitido']);
    exit;
}

try {
    $nombre = trim($_POST['nombre']);
    $precio = floatval($_POST['precio']);
    $stock = intval($_POST['stock'] ?? 0);
    $id_categoria = !empty($_POST['id_categoria']) ? intval($_POST['id_categoria']) : null;
    $descripcion = trim($_POST['descripcion'] ?? '');

    // Validaciones
    if (empty($nombre) || $precio <= 0) {
        echo json_encode(['success' => false, 'message' => 'Nombre y precio son obligatorios']);
        exit;
    }

    // Insertar producto
    $stmt = $pdo->prepare("INSERT INTO productos (nombre, precio, stock, id_categoria, descripcion, activo) 
                          VALUES (?, ?, ?, ?, ?, 1)");

    $stmt->execute([$nombre, $precio, $stock, $id_categoria, $descripcion]);

    $id_producto = $pdo->lastInsertId();

    // Obtener datos del producto recién creado
    $producto = $pdo->query("SELECT * FROM productos WHERE id_producto = $id_producto")->fetch();

    echo json_encode([
        'success' => true,
        'message' => 'Producto guardado correctamente',
        'producto' => [
            'id_producto' => $id_producto,
            'nombre' => $producto['nombre'],
            'precio' => $producto['precio'],
            'stock' => $producto['stock']
        ]
    ]);
} catch (PDOException $e) {
    error_log('Error en guardar_rapido.php: ' . $e->getMessage());
    echo json_encode(['success' => false, 'message' => 'Error en el servidor: ' . $e->getMessage()]);
}
