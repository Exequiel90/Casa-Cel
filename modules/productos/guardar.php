<?php
require_once '../../includes/config.php';
requireAuth();
requireVendedor();

header('Content-Type: application/json');

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    http_response_code(405);
    echo json_encode(['success' => false, 'message' => 'Método no permitido']);
    exit;
}

try {
    $nombre = trim($_POST['nombre'] ?? '');
    $precio = floatval($_POST['precio'] ?? 0);
    $descripcion = trim($_POST['descripcion'] ?? '');
    $stock = intval($_POST['stock'] ?? 0);
    $id_proveedor = intval($_POST['id_proveedor'] ?? 0);
    $id_categoria = intval($_POST['id_categoria'] ?? 0);
    $activo = intval($_POST['activo'] ?? 1);

    // Validaciones
    if (empty($nombre) || $precio <= 0 || $id_proveedor <= 0 || $id_categoria <= 0) {
        throw new Exception("Todos los campos obligatorios deben estar completos");
    }

    // Procesar imagen
    $nombre_imagen = '';
    if (isset($_FILES['imagen']) && $_FILES['imagen']['error'] === UPLOAD_ERR_OK) {
        // Validar tipo de archivo
        $extension = strtolower(pathinfo($_FILES['imagen']['name'], PATHINFO_EXTENSION));
        $extensiones_permitidas = ['jpg', 'jpeg', 'png', 'webp'];

        if (!in_array($extension, $extensiones_permitidas)) {
            throw new Exception("Solo se permiten imágenes JPG, PNG y WEBP");
        }

        // Validar tamaño (2MB máximo)
        if ($_FILES['imagen']['size'] > 2 * 1024 * 1024) {
            throw new Exception("La imagen no debe superar los 2MB");
        }

        $nombre_imagen = uniqid() . '.' . $extension;
        $ruta_destino = '../../uploads/' . $nombre_imagen;

        if (!move_uploaded_file($_FILES['imagen']['tmp_name'], $ruta_destino)) {
            throw new Exception("Error al subir la imagen");
        }
    }

    // Insertar producto
    $stmt = $pdo->prepare("
        INSERT INTO productos (nombre, precio, descripcion, stock, imagen, id_proveedor, id_categoria, activo) 
        VALUES (?, ?, ?, ?, ?, ?, ?, ?)
    ");

    $stmt->execute([$nombre, $precio, $descripcion, $stock, $nombre_imagen, $id_proveedor, $id_categoria, $activo]);

    echo json_encode([
        'success' => true,
        'message' => 'Producto agregado correctamente',
        'producto_id' => $pdo->lastInsertId()
    ]);
} catch (Exception $e) {
    http_response_code(400);
    echo json_encode([
        'success' => false,
        'message' => $e->getMessage()
    ]);
}
