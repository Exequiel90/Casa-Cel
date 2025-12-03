<?php
// modules/productos/actualizar.php
require_once '../../includes/config.php';
require_once 'access_check.php';

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    json_response(false, 'Método no permitido');
}

try {
    // Validar y sanitizar datos
    $id = isset($_POST['id']) ? intval($_POST['id']) : 0;
    $nombre = isset($_POST['nombre']) ? trim($_POST['nombre']) : '';
    $precio = isset($_POST['precio']) ? floatval($_POST['precio']) : 0;
    $descripcion = isset($_POST['descripcion']) ? trim($_POST['descripcion']) : '';
    $stock = isset($_POST['stock']) ? intval($_POST['stock']) : 0;
    $id_categoria = isset($_POST['id_categoria']) ? intval($_POST['id_categoria']) : 0;
    $id_proveedor = isset($_POST['id_proveedor']) ? intval($_POST['id_proveedor']) : 0;
    $activo = isset($_POST['activo']) ? intval($_POST['activo']) : 1;
    $imagen_actual = isset($_POST['imagen_actual']) ? trim($_POST['imagen_actual']) : '';

    // Validaciones
    if ($id <= 0) {
        json_response(false, 'ID de producto inválido');
    }

    if (empty($nombre)) {
        json_response(false, 'El nombre del producto es obligatorio');
    }

    if ($precio <= 0) {
        json_response(false, 'El precio debe ser mayor a cero');
    }

    if ($id_categoria <= 0) {
        json_response(false, 'Debe seleccionar una categoría válida');
    }

    if ($id_proveedor <= 0) {
        json_response(false, 'Debe seleccionar un proveedor válido');
    }

    if ($stock < 0) {
        json_response(false, 'El stock no puede ser negativo');
    }

    // Verificar que el producto existe
    $stmt = $pdo->prepare("SELECT imagen FROM productos WHERE id_producto = ?");
    $stmt->execute([$id]);
    $productoExistente = $stmt->fetch();

    if (!$productoExistente) {
        json_response(false, 'Producto no encontrado');
    }

    // Manejar el upload de nueva imagen (si se proporcionó)
    $nombreImagen = $imagen_actual; // Por defecto mantener la imagen actual
    $imagenAnterior = $productoExistente['imagen'];

    if (isset($_FILES['imagen']) && $_FILES['imagen']['error'] === UPLOAD_ERR_OK) {

        // Validar tipo de archivo
        $tiposPermitidos = ['image/jpeg', 'image/jpg', 'image/png'];
        $tipoArchivo = $_FILES['imagen']['type'];

        if (!in_array($tipoArchivo, $tiposPermitidos)) {
            json_response(false, 'Solo se permiten imágenes JPG, JPEG o PNG');
        }

        // Validar tamaño (máximo 2MB)
        $tamañoMaximo = 2 * 1024 * 1024; // 2MB en bytes
        if ($_FILES['imagen']['size'] > $tamañoMaximo) {
            json_response(false, 'La imagen no debe superar los 2MB');
        }

        // Generar nombre único para la nueva imagen
        $extension = pathinfo($_FILES['imagen']['name'], PATHINFO_EXTENSION);
        $nombreImagen = uniqid() . '.' . $extension;

        // Ruta donde se guardará la imagen
        $rutaDestino = BASE_PATH . '/img/' . $nombreImagen;

        // Verificar que la carpeta img existe
        $carpetaImg = BASE_PATH . '/img/';
        if (!file_exists($carpetaImg)) {
            mkdir($carpetaImg, 0755, true);
        }

        // Mover el archivo
        if (!move_uploaded_file($_FILES['imagen']['tmp_name'], $rutaDestino)) {
            json_response(false, 'Error al subir la nueva imagen');
        }

        // Si se subió correctamente la nueva imagen, eliminar la anterior
        if (!empty($imagenAnterior) && file_exists(BASE_PATH . '/img/' . $imagenAnterior)) {
            unlink(BASE_PATH . '/img/' . $imagenAnterior);
        }
    }

    // Actualizar el producto
    $stmt = $pdo->prepare("UPDATE productos 
                          SET nombre = ?, precio = ?, descripcion = ?, stock = ?, 
                              imagen = ?, id_proveedor = ?, id_categoria = ?, activo = ?
                          WHERE id_producto = ?");

    $stmt->execute([
        $nombre,
        $precio,
        $descripcion,
        $stock,
        $nombreImagen,
        $id_proveedor,
        $id_categoria,
        $activo,
        $id
    ]);

    json_response(true, 'Producto actualizado correctamente');
} catch (PDOException $e) {
    // Si hubo error y se subió una nueva imagen, eliminarla
    if (isset($nombreImagen) && $nombreImagen !== $imagen_actual && file_exists(BASE_PATH . '/img/' . $nombreImagen)) {
        unlink(BASE_PATH . '/img/' . $nombreImagen);
    }

    error_log("Error al actualizar producto: " . $e->getMessage());
    json_response(false, 'Error al actualizar el producto. Por favor, intente nuevamente.');
}
