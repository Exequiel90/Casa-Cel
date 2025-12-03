<?php
// modules/proveedores/localidades.php
require_once '../../includes/config.php';
require_once 'access_check.php';

header('Content-Type: application/json; charset=utf-8');

try {
    // Obtener localidades por provincia
    if (isset($_GET['provincia'])) {
        $provinciaId = intval($_GET['provincia']);

        if ($provinciaId <= 0) {
            echo json_encode([]);
            exit;
        }

        $stmt = $pdo->prepare("SELECT id_localidad, nombre 
                              FROM localidades 
                              WHERE id_provincia = ? 
                              ORDER BY nombre");
        $stmt->execute([$provinciaId]);
        $localidades = $stmt->fetchAll();

        echo json_encode($localidades, JSON_UNESCAPED_UNICODE);
        exit;
    }

    // Obtener datos de una localidad específica (para edición)
    if (isset($_GET['localidad'])) {
        $localidadId = intval($_GET['localidad']);

        if ($localidadId <= 0) {
            echo json_encode(['success' => false, 'message' => 'ID inválido']);
            exit;
        }

        $stmt = $pdo->prepare("SELECT l.*, p.id_provincia 
                              FROM localidades l
                              JOIN provincias p ON l.id_provincia = p.id_provincia
                              WHERE l.id_localidad = ?");
        $stmt->execute([$localidadId]);
        $localidad = $stmt->fetch();

        if ($localidad) {
            echo json_encode($localidad, JSON_UNESCAPED_UNICODE);
        } else {
            echo json_encode(['success' => false, 'message' => 'Localidad no encontrada']);
        }
        exit;
    }

    echo json_encode([]);
} catch (PDOException $e) {
    error_log("Error en localidades.php: " . $e->getMessage());
    echo json_encode(['success' => false, 'message' => 'Error al obtener localidades']);
}
