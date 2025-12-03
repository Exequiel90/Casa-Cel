<?php
// modules/productos/eliminar.php
require_once '../../includes/config.php';
require_once 'access_check.php';

if ($_SERVER['REQUEST_METHOD'] !== 'DELETE') {
    json_response(false, 'Método no permitido');
}

$id = isset($_GET['id']) ? intval($_GET['id']) : 0;

if ($id <= 0) {
    json_response(false, 'ID de producto inválido');
}

try {
    // Verificar si el producto existe y obtener su imagen
    $stmt = $pdo->prepare("SELECT imagen FROM productos WHERE id_producto = ?");
    $stmt->execute([$id]);
    $producto = $stmt->fetch();

    if (!$producto) {
        json_response(false, 'Producto no encontrado');
    }

    // Verificar si el producto está en detalles de venta
    $stmt = $pdo->prepare("SELECT COUNT(*) as total FROM detalle_venta WHERE id_producto = ?");
    $stmt->execute([$id]);
    $resultado = $stmt->fetch();

    if ($resultado['total'] > 0) {
        json_response(false, 'No se puede eliminar el producto porque tiene ventas asociadas');
    }

    // Verificar si el producto está en detalles de compra
    $stmt = $pdo->prepare("SELECT COUNT(*) as total FROM detalle_compra WHERE id_producto = ?");
    $stmt->execute([$id]);
    $resultado = $stmt->fetch();

    if ($resultado['total'] > 0) {
        json_response(false, 'No se puede eliminar el producto porque tiene compras asociadas');
    }

    // Eliminar el producto
    $stmt = $pdo->prepare("DELETE FROM productos WHERE id_producto = ?");
    $stmt->execute([$id]);

    if ($stmt->rowCount() > 0) {
        // Si se eliminó correctamente, eliminar la imagen del servidor
        if (!empty($producto['imagen'])) {
            $rutaImagen = BASE_PATH . '/img/' . $producto['imagen'];
            if (file_exists($rutaImagen)) {
                unlink($rutaImagen);
            }
        }

        json_response(true, 'Producto eliminado correctamente');
    } else {
        json_response(false, 'No se pudo eliminar el producto');
    }
} catch (PDOException $e) {
    error_log("Error al eliminar producto: " . $e->getMessage());

    if ($e->getCode() == '23000') {
        json_response(false, 'No se puede eliminar el producto porque tiene registros asociados');
    }

    json_response(false, 'Error al eliminar el producto. Por favor, intente nuevamente.');
}
