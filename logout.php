<?php
// logout.php - Versión robusta que funciona desde cualquier ubicación
session_start();

// Destruir toda la información de la sesión
$_SESSION = array();

// Borrar la cookie de sesión
if (ini_get("session.use_cookies")) {
    $params = session_get_cookie_params();
    setcookie(
        session_name(),
        '',
        time() - 42000,
        $params["path"],
        $params["domain"],
        $params["secure"],
        $params["httponly"]
    );
}

// Finalmente, destruir la sesión
session_destroy();

// Redirigir al login usando ruta absoluta
$protocol = (isset($_SERVER['HTTPS']) && $_SERVER['HTTPS'] === 'on') ? "https" : "http";
$host = $_SERVER['HTTP_HOST'];

// Determinar la ruta base
$current_path = $_SERVER['REQUEST_URI'];
if (strpos($current_path, '/admin/') !== false) {
    // Si estamos en admin, redirigir a la raíz
    $base_path = dirname(dirname($_SERVER['SCRIPT_NAME']));
} else {
    $base_path = dirname($_SERVER['SCRIPT_NAME']);
}

// Asegurarse de que la ruta base no termine con //
$base_path = rtrim($base_path, '/');

header('Location: ' . $protocol . '://' . $host . $base_path . '/login.php');
exit;
