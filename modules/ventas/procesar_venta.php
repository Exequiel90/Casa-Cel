<?php
require_once __DIR__ . '/../../includes/config.php';
require_once 'access_check.php';

// Iniciar sesión si no está iniciada
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

try {
    // Iniciar transacción
    $pdo->beginTransaction();

    // 1. Verificar o registrar cliente
    $dni = $_POST['dni'];
    $nombre = $_POST['nombre'];
    $direccion = $_POST['direccion'] ?? null;
    $telefono = $_POST['telefono'] ?? null;

    // Buscar cliente existente
    $stmt = $pdo->prepare("SELECT id_cliente FROM clientes WHERE dni = ?");
    $stmt->execute([$dni]);
    $cliente = $stmt->fetch();

    if ($cliente) {
        $id_cliente = $cliente['id_cliente'];
    } else {
        // Registrar nuevo cliente
        $stmt = $pdo->prepare("INSERT INTO clientes (dni, nombre, direccion, telefono) VALUES (?, ?, ?, ?)");
        $stmt->execute([$dni, $nombre, $direccion, $telefono]);
        $id_cliente = $pdo->lastInsertId();
    }

    // 2. Registrar la venta
    $total = calcularTotalVenta(); // Implementa esta función
    $metodo_pago = $_POST['metodo_pago'];

    $stmt = $pdo->prepare("INSERT INTO ventas 
                          (id_cliente, fecha, total, metodo_pago, estado) 
                          VALUES (?, NOW(), ?, ?, 'completada')");
    $stmt->execute([$id_cliente, $total, $metodo_pago]);
    $id_venta = $pdo->lastInsertId();

    // 3. Registrar detalles de venta
    foreach ($_SESSION['carrito'] as $item) {
        $stmt = $pdo->prepare("INSERT INTO detalle_venta 
                              (id_venta, id_producto, cantidad, precio_unitario) 
                              VALUES (?, ?, ?, ?)");
        $stmt->execute([
            $id_venta,
            $item['id_producto'],
            $item['cantidad'],
            $item['precio']
        ]);

        // Actualizar stock
        $stmt = $pdo->prepare("UPDATE productos SET stock = stock - ? WHERE id_producto = ?");
        $stmt->execute([$item['cantidad'], $item['id_producto']]);
    }

    // Confirmar transacción
    $pdo->commit();

    // Limpiar carrito
    unset($_SESSION['carrito']);

    $_SESSION['exito'] = "Venta registrada correctamente con ID: $id_venta";
    header("Location: ventas.php");
    exit();
} catch (PDOException $e) {
    // Revertir transacción en caso de error
    if ($pdo->inTransaction()) {
        $pdo->rollBack();
    }

    $_SESSION['error'] = "Error al procesar la venta: " . $e->getMessage();
    header("Location: nueva_venta.php");
    exit();
}

function calcularTotalVenta()
{
    $total = 0;
    foreach ($_SESSION['carrito'] as $item) {
        $total += $item['precio'] * $item['cantidad'];
    }
    return $total;
}
