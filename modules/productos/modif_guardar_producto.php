<?php
require_once __DIR__ . '/../../includes/config.php';
require_once 'access_check.php';

header('Content-Type: application/json');

try {
    $nombre = $_POST['nombre'] ?? '';
    $descripcion = $_POST['descripcion'] ?? '';
    $precio = floatval($_POST['precio'] ?? 0);
    $stock = intval($_POST['stock'] ?? 0);
    $id_categoria = !empty($_POST['id_categoria']) ? intval($_POST['id_categoria']) : null;
    $id_proveedor = !empty($_POST['id_proveedor']) ? intval($_POST['id_proveedor']) : null;
    $activo = isset($_POST['activo']) ? 1 : 0;

    // Validaciones básicas
    if (empty($nombre)) {
        throw new Exception("El nombre del producto es requerido");
    }

    if ($precio <= 0) {
        throw new Exception("El precio debe ser mayor que cero");
    }

    // Manejo de la imagen
    $imagen = null;
    if (!empty($_FILES['imagen']['name'])) {
        $uploadDir = __DIR__ . '/../../uploads/productos/';
        if (!is_dir($uploadDir)) {
            mkdir($uploadDir, 0755, true);
        }

        $ext = pathinfo($_FILES['imagen']['name'], PATHINFO_EXTENSION);
        $filename = uniqid() . '.' . $ext;
        $targetPath = $uploadDir . $filename;

        if (move_uploaded_file($_FILES['imagen']['tmp_name'], $targetPath)) {
            $imagen = $filename;
        }
    }

    $stmt = $pdo->prepare("INSERT INTO productos 
                          (nombre, descripcion, precio, stock, id_categoria, id_proveedor, imagen, activo) 
                          VALUES (?, ?, ?, ?, ?, ?, ?, ?)");
    $stmt->execute([$nombre, $descripcion, $precio, $stock, $id_categoria, $id_proveedor, $imagen, $activo]);

    echo json_encode(['success' => true, 'message' => 'Producto guardado correctamente']);
} catch (Exception $e) {
    echo json_encode(['success' => false, 'message' => $e->getMessage()]);
}
